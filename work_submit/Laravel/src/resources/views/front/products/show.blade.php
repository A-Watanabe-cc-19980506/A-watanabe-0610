<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>{{ $product->name }}</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
  </head>
  <body>
    <header class="top_area">
      <div class="header_list">
        <div class="start-section"><a href="{{ route('dashboard') }}" class="brand_name">No Name</a></div>
        <div class="center-section"></div>
        <div class="end-section">
          <ul class="header_ul">
            <li class="header_li"><a class="li_a" href="{{ route('front.notices.index') }}">お知らせ</a></li>
            @guest
              <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
              <li class="header_li"><a class="li_a" href="{{ route('register.show') }}">会員登録</a></li>
            @else
              <li class="header_li">
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="li_a">ログアウト</button></form>
              </li>
            @endguest
          </ul>
        </div>
      </div>
    </header>
    <div id="container">
      <div class="product_div">
        <div class="left_div">
          @if($product->image_path)
            <img class="detail_image" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
          @endif
        </div>
        <div class="right_div">
          <p class="product_name">{{ $product->name }}</p>
          @auth
            @php $isFav = isset($isFavorited) ? (bool)$isFavorited : false; @endphp
            <span class="material-symbols-outlined {{ $isFav ? 'fav_on' : '' }}" id="fav_icon" aria-pressed="{{ $isFav ? 'true' : 'false' }}">{{ $isFav ? 'favorite' : 'favorite_border' }}</span>
          @endauth
          <p><span class="price">¥{{ number_format($product->price) }}</span>(税込)</p>
          <div class="note">
            <p><strong>注意事項</strong></p>
            <p>発送にはご注文から最長で1週間かかります。</p>
            <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
            <p>離島への配送は、別途料金をいただく場合がございます。</p>
          </div>
          <div class="buy_btn"><a href="#" id="buy-btn">購入に進む</a></div>
        </div>
      </div>
    </div>
    @guest
    <script>
      document.addEventListener('DOMContentLoaded',function(){
        var btn=document.getElementById('buy-btn');
        if(!btn)return;
        btn.addEventListener('click',function(e){
          e.preventDefault();
          alert('購入するにはログインが必要です。');
        });
      });
    </script>
    @endguest
    @auth
    <span hidden id="hidden_product_id" data-product-id="{{ $product->id }}"></span>
    <span hidden id="hidden_user_id" data-user-id="{{ auth()->id() }}"></span>
    <script>
      (function(){
        const header=document.querySelector('.top_area');
        const container=document.getElementById('container');
        if(header&&container)container.style.height='calc(100% - '+header.offsetHeight+'px)';
        const icon=document.getElementById('fav_icon');
        if(!icon)return;
        const pid=document.getElementById('hidden_product_id').dataset.productId;
        const token=document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        icon.addEventListener('click',async()=>{
          const pressed=icon.getAttribute('aria-pressed')==='true';
          const res=await fetch(`/favorites/${pid}`,{method:pressed?'DELETE':'POST',headers:{'X-CSRF-TOKEN':token,'Accept':'application/json'}});
          if(!res.ok){alert('お気に入り更新に失敗しました');return;}
          const now=!pressed;
          icon.setAttribute('aria-pressed',now?'true':'false');
          icon.textContent=now?'favorite':'favorite_border';
          icon.classList.toggle('fav_on',now);
        });
      })();
    </script>
    @endauth
  </body>
</html>
