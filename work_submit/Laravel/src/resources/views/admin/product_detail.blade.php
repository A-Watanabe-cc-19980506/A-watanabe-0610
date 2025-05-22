<html>

<head>
    <title></title>
    <link rel="stylesheet" href="{{ asset('css/product_detail.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <link rel="preload" as="style"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        onload="this.onload=null;this.rel='stylesheet';">
    <noscript>
        <link rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    </noscript>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <header class="header" style="height: 3rem;">
        @include('admin.header')
    </header>
    <div class="container">
        <div class="product_div">
            <div class="left_div">
                <img class="product_image" src="{{ Storage::url($products->image_path) }}">
            </div>
            <div class="right_div">
                <p class="product_name">{{ $products['name'] }}</p>
                @if(auth()->user())
                    <span class="material-symbols-outlined visibility {{ $favorited ? 'favorite_on' : '' }}"
                        data-favorite-id="{{$products['id']}}">favorite</span>
                @endif
                <p>
                    <span class="price">¥{{ number_format(floor($products['price']*1.1)) }}</span>
                    (税込)
                </p>
                <div class="note">
                    <p>
                        <strong>注意事項</strong>
                    </p>
                    <p>発送にはご注文から最長で１週間かかります。</p>
                    <p>お住いの地域によっては、発送からご到着まで最長３日間かかります。</p>
                    <p>離島への配送は、別途料金をいただく場合がございます。</p>
                </div><br>
                @if(auth()->check())
                    <div class="buy_btn">
                        <a href="#">購入に進む</a>
                    </div>
                @else
                    <div class="buy_btn">
                        <a href="#" onclick="alert('購入するにはログインが必要です。');">購入に進む</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <script>
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $("[name='csrf-token']").attr("content") },
        })

        $(function () {
            var canAjax = true;
            $('.material-symbols-outlined').on('click', function () {
                if (!canAjax) {
                    return;
                }
                canAjax = false;

                var $this = $(this);
                id = $this.data('favorite-id');
                $.ajax({
                    url: "{{ route('favorite') }}",
                    method: "POST",
                    data: { product_id: id },
                    dataType: "json",
                }).done(function (res) {
                    $this.toggleClass('favorite_on');
                }).always(function () {
                    canAjax = true;
                });
            });
        });
    </script>
    <script>
        document.fonts.ready.then(() => {
            document.querySelectorAll('.material-symbols-outlined').forEach(el => {
                el.classList.add('font-loaded');
            });
        });
    </script>

</body>

</html>