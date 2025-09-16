$('#fav_icon').on('click', function () {
  const $icon = $(this);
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
    method: 'POST', // Laravel expects POST for spoofed methods
    data: data,
  })
    .done(function (data) {
      console.log('お気に入り更新成功');
      $icon.toggleClass('fav_on');
    })
    .fail(function () {
      alert('お気に入りの更新に失敗しました');
    });
});