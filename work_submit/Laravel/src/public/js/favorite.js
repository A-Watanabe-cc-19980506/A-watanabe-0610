$('#fav_icon').on('click', function () {
  const $icon = $(this);
  // すでに無効化されていたら何もしない
  if ($icon.prop('disabled')) return;
  // ボタンを無効化（連打防止）
  $icon.prop('disabled', true);

  const method = $icon.hasClass('fav_on') ? 'DELETE' : 'POST';
  const url = method === 'POST'
    ? $icon.data('fav_url_post')
    : $icon.data('fav_url_delete');

  const data = method === 'DELETE' ? { _method: 'DELETE' } : {};

  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    url: url,
    method: 'POST',
    data: data,
  })
    .done(function () {
      console.log('お気に入り更新成功');
      $icon.toggleClass('fav_on');
    })
    .fail(function () {
      alert('お気に入り更新失敗');
    })
    .always(function () {
      // 処理完了後にボタンを再度有効化
      $icon.prop('disabled', false);
    });
});