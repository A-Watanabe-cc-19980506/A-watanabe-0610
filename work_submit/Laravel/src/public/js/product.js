function delete_alert(e) {
    if (!confirm('本当に削除しますか？')) {
        document.getElementById('delete-{{ $product->id }}').submit();
    }
  }