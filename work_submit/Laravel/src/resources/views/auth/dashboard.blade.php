<!DOCTYPE html>
  <html lang="ja">
    <head>
      <meta charset="utf-8">
      <title>No Name</title>
      <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
      <link rel="stylesheet" href="{{ asset('css/top.css') }}">
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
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
                  <form id="logout-form" method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="li_a">ログアウト</button></form>
                </li>
              @endguest
            </ul>
          </div>
        </div>
        <div class="products_tub_list">
          <input id="list" type="radio" name="tab_item" checked>
          <label class="tab_label" for="list">一覧</label>
          <input id="favorite" type="radio" name="tab_item">
          <label class="tab_label" for="favorite">お気に入り</label>
          <input id="category" type="radio" name="tab_item">
          <label class="tab_label" for="category">カテゴリ別</label>
        </div>
      </header>
      <div id="container">
        <div id="list_content">
          @if(($products ?? collect())->isEmpty())
            <div class="empty">現在、商品はありません。</div>
          @else
            <div class="triple_div_parent" id="all_list">
              @foreach($products as $p)
                <div class="triple_div_child product" data-id="{{ $p->id }}">
                  <a class="product_link" href="{{ route('front.products.show', $p) }}">
                    <div class="product_list_div">
                      <div class="product_upper">@if($p->image_path)<img src="{{ asset('storage/'.$p->image_path) }}" class="product_img" alt="{{ $p->name }}">@endif</div>
                      <div class="product_bottom">
                        <span class="product_name">{{ $p->name }}</span>&nbsp;&nbsp;
                        <span class="product_price">¥{{ number_format($p->price) }}</span>
                      </div>
                    </div>
                  </a>
                </div>
              @endforeach
            </div>
          @endif
        </div>
        <div id="favorite_content">
          @guest
            お気に入り機能はログインするとご利用できます。
          @else
            @php $favOnly = ($products ?? collect())->filter(fn($p)=>in_array($p->id,$favoriteIds??[])); @endphp
            @if($favOnly->isEmpty())
              <div class="empty" id="fav_empty">お気に入り登録されている商品はありません。</div>
            @else
              <div class="triple_div_parent" id="fav_list">
                @foreach($favOnly as $p)
                  <div class="triple_div_child product" data-id="{{ $p->id }}">
                    <a class="product_link" href="{{ route('front.products.show', $p) }}">
                      <div class="product_list_div">
                        <div class="product_upper">@if($p->image_path)<img src="{{ asset('storage/'.$p->image_path) }}" class="product_img" alt="{{ $p->name }}">@endif</div>
                        <div class="product_bottom">
                          <span class="product_name">{{ $p->name }}</span>&nbsp;&nbsp;
                          <span class="product_price">¥{{ number_format($p->price) }}</span>
                        </div>
                      </div>
                    </a>
                  </div>
                @endforeach
              </div>
            @endif
          @endguest
        </div>
        <div id="category_content">
          <div class="triple_div_parent">
            <div class="triple_div_child">
              <a class="product_link" href="{{ route('front.categories.show', 1) }}">
                <div class="product_list_div">
                  <div class="product_upper"><div class="img_space"></div><img src="{{ asset('img/category/fashion.jpg') }}" class="product_img" alt="ファッション"><div class="img_space"></div></div>
                  <div class="product_bottom"><div class="img_space"></div><span>ファッション</span><div class="img_space"></div></div>
                </div>
              </a>
            </div>
            <div class="triple_div_child">
              <a class="product_link" href="{{ route('front.categories.show', 2) }}">
                <div class="product_list_div">
                  <div class="product_upper"><div class="img_space"></div><img src="{{ asset('img/category/toys.jpg') }}" class="product_img" alt="ホビー"><div class="img_space"></div></div>
                  <div class="product_bottom"><div class="img_space"></div><span>ホビー</span><div class="img_space"></div></div>
                </div>
              </a>
            </div>
            <div class="triple_div_child">
              <a class="product_link" href="{{ route('front.categories.show', 3) }}">
                <div class="product_list_div">
                  <div class="product_upper"><div class="img_space"></div><img src="{{ asset('img/category/books.jpg') }}" class="product_img" alt="書籍"><div class="img_space"></div></div>
                  <div class="product_bottom"><div class="img_space"></div><span>書籍</span><div class="img_space"></div></div>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
      <script>
        const ids=['list','favorite','category'];const contents={list:document.getElementById('list_content'),favorite:document.getElementById('favorite_content'),category:document.getElementById('category_content')};function apply(){ids.forEach(id=>{const checked=document.getElementById(id).checked;contents[id].style.display=checked?'block':'none';});}ids.forEach(id=>document.getElementById(id).addEventListener('change',apply));apply();
        @auth
        const token=document.querySelector('meta[name="csrf-token"]').getAttribute('content');function buildCardHTML(id,name,price,img){const imgHTML=img?`<img src="${img}" class="product_img" alt="${name}">`:'';return `<div class="triple_div_child product" data-id="${id}"><a class="product_link" href="/products/${id}"><div class="product_list_div"><div class="product_upper">${imgHTML}</div><div class="product_bottom"><span class="product_name">${name}</span>&nbsp;&nbsp;<span class="product_price">¥${price.toLocaleString()}</span></div></div></a></div>`;}function ensureFavList(){let favList=document.getElementById('fav_list');if(!favList){const empty=document.getElementById('fav_empty');if(empty)empty.remove();favList=document.createElement('div');favList.className='triple_div_parent';favList.id='fav_list';contents.favorite.appendChild(favList);}return favList;}function updateFavDOM(icon,nowFav){const card=icon.closest('.product');const id=Number(icon.dataset.id);const name=card.querySelector('.product_name')?.textContent?.trim()||'';const priceText=card.querySelector('.product_price')?.textContent?.replace(/[^\d]/g,'')||'0';const price=Number(priceText||0);const imgEl=card.querySelector('.product_upper img');const img=imgEl?imgEl.getAttribute('src'):'';if(nowFav){const favList=ensureFavList();if(!favList.querySelector(`.product[data-id="${id}"]`)){favList.insertAdjacentHTML('beforeend',buildCardHTML(id,name,price,img));}}else{const inFav=contents.favorite.querySelector(`.product[data-id="${id}"]`);if(inFav){inFav.remove();if(!contents.favorite.querySelector('.product')){let empty=document.createElement('div');empty.className='empty';empty.id='fav_empty';empty.textContent='お気に入り登録されている商品はありません。';contents.favorite.appendChild(empty);}}}}document.querySelectorAll('.fav_icon').forEach(icon=>{icon.addEventListener('click',async(e)=>{e.preventDefault();e.stopPropagation();const pressed=icon.getAttribute('aria-pressed')==='true';const id=icon.dataset.id;const res=await fetch(`/favorites/${id}`,{method:pressed?'DELETE':'POST',headers:{'X-CSRF-TOKEN':token,'Accept':'application/json'}});if(!res.ok){alert('お気に入り更新に失敗しました');return;}const now=!pressed;icon.setAttribute('aria-pressed',now?'true':'false');icon.textContent=now?'favorite':'favorite_border';icon.classList.toggle('fav_on',now);updateFavDOM(icon,now);});});
        @endauth
      </script>
    </body>
  </html>
