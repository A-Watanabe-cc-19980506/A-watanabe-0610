<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
  </head>
  <body>
    @include('shop.layouts.header', ['showTabs' => true])
    
    <div class="tab-contents">
      <div class="tab-content__item active" id="list">
        @include('shop.layouts.list', ['products' => $products])
      </div>
      <div class="tab-content__item" id="favorite">
        @auth
          @include('shop.layouts.list', ['products' => $favoriteProducts])
        @endauth
        @guest
          <div>お気に入り機能はログインするとご利用できます。</div>
        @endguest
      </div>
      <div class="tab-content__item" id="category">
        @include('shop.layouts.category', ['categories' => $categories])
      </div>
    </div>

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const tabButtons = document.querySelectorAll(".main-header__tab-button");
        const tabContents = document.querySelectorAll(".tab-content__item");

        tabButtons.forEach(button => {
          button.addEventListener("click", () => {
            tabButtons.forEach(btn => btn.classList.remove("active"));
            tabContents.forEach(content => content.classList.remove("active"));

            button.classList.add("active");

            const tabId = button.getAttribute("data-tab");
            document.getElementById(tabId).classList.add("active");
          });
        });
      });
    </script>
  </body>
</html>