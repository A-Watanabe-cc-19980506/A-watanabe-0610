<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <title>商品一覧</title>
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  <link rel="stylesheet" href="{{ asset('css/top.css') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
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
            @if(auth()->user()->role === \App\Models\User::ROLE_ADMIN)
              <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
            @endif
            <li class="header_li">
              <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="li_a">ログアウト</button></form>
            </li>
          @endguest
        </ul>
      </div>
    </div>
  </header>
  <main id="container">
    <h1 class="page_title">商品一覧</h1>
    <div class="products_tub_list">
      <button type="button" class="tab_label active" data-tab="all">すべて</button>
      <button type="button" class="tab_label" data-tab="fav">お気に入り</button>
      <button type="button" class="tab_label" data-tab="cat">カテゴリ</button>
    </div>
    <div id="cat-pills" class="pill_row" hidden>
      <button type="button" class="pill active" data-cat="all">すべて</button>
      @foreach($categories as $c)
        <button type="button" class="pill" data-cat="{{ $c->id }}">{{ $c->category }}</button>
      @endforeach
    </div>
    <div id="cards" class="triple_div_parent">
      @foreach($products as $p)
        @php $isFav = in_array($p->id, $favoriteIds ?? []); @endphp
        <article class="triple_div_child product" data-id="{{ $p->id }}" data-cat="{{ $p->category_id }}" data-fav="{{ $isFav ? '1' : '0' }}">
          <a class="product_link" href="{{ route('front.products.show', $p) }}">
            <div class="product_list_div">
              <div class="product_upper">
                @if($p->image_path)
                  <img src="{{ asset('storage/'.$p->image_path) }}" class="product_img" alt="{{ $p->name }}">
                @endif
              </div>
              <div class="product_bottom">
                <span class="product_name">{{ $p->name }}</span>
                <span class="product_price">¥{{ number_format($p->price) }}</span>
              </div>
              <div class="product_meta"><span class="product_category">カテゴリ：{{ $p->category->category ?? 'なし' }}</span></div>
            </div>
          </a>
          @auth
            <button type="button" class="fav_btn" aria-pressed="{{ $isFav ? 'true' : 'false' }}">{{ $isFav ? '★ お気に入り' : '☆ お気に入りに追加' }}</button>
          @endauth
        </article>
      @endforeach
    </div>
    @guest
      <div id="fav-guest" class="empty" hidden>お気に入り機能はログインするとご利用できます。</div>
    @endguest
    @auth
      <div id="fav-empty" class="empty" hidden>お気に入り登録されている商品はありません。</div>
    @endauth
  </main>
  <script>
    const tabs=Array.from(document.querySelectorAll('.tab_label'));const pills=document.getElementById('cat-pills');const cards=Array.from(document.querySelectorAll('.product'));const favGuest=document.getElementById('fav-guest');const favEmpty=document.getElementById('fav-empty');function setActiveTab(name){tabs.forEach(t=>t.classList.toggle('active',t.dataset.tab===name));pills.hidden=(name!=='cat');applyFilters();}tabs.forEach(t=>t.addEventListener('click',()=>setActiveTab(t.dataset.tab)));document.querySelectorAll('#cat-pills .pill').forEach(p=>{p.addEventListener('click',()=>{document.querySelectorAll('#cat-pills .pill').forEach(x=>x.classList.remove('active'));p.classList.add('active');applyFilters();});});function applyFilters(){const activeTab=document.querySelector('.tab_label.active').dataset.tab;const activeCat=document.querySelector('#cat-pills .pill.active')?.dataset.cat||'all';let anyShown=false;cards.forEach(card=>{const isFav=card.dataset.fav==='1';const catId=card.dataset.cat;let show=true;if(activeTab==='fav'){@if(!auth()->check())show=false;@else show=isFav;@endif}else if(activeTab==='cat'){show=(activeCat==='all')?true:String(catId)===String(activeCat);}card.hidden=!show;if(show)anyShown=true;});if(activeTab==='fav'){@if(!auth()->check())favGuest.hidden=false;@else favGuest&& (favGuest.hidden=true);favEmpty.hidden=anyShown;@endif}else{favGuest&& (favGuest.hidden=true);favEmpty&& (favEmpty.hidden=true);}}applyFilters();@auth const token=document.querySelector('meta[name="csrf-token"]').getAttribute('content');document.querySelectorAll('.fav_btn').forEach(btn=>{btn.addEventListener('click',async(e)=>{const card=e.currentTarget.closest('.product');const id=card.dataset.id;const isFav=card.dataset.fav==='1';const res=await fetch(`/favorites/${id}`,{method:isFav?'DELETE':'POST',headers:{'X-CSRF-TOKEN':token,'Accept':'application/json'}});if(res.ok){const nowFav=!isFav;card.dataset.fav=nowFav?'1':'0';e.currentTarget.setAttribute('aria-pressed',nowFav?'true':'false');e.currentTarget.textContent=nowFav?'★ お気に入り':'☆ お気に入りに追加';if(document.querySelector('.tab_label.active')?.dataset.tab==='fav')applyFilters();}else{alert('お気に入り更新に失敗しました');}});});@endauth
  </script>
</body>
</html>
