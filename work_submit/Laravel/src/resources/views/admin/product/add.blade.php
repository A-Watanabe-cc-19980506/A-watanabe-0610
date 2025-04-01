 <html>

 <head>
   <title>商品追加</title>
   <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
   <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
 </head>

 <body>
   <div id="container">
     <form method="post" action="{{ route('admin.add.complete') }}" enctype="multipart/form-data">
       {{ csrf_field() }}
       <label class="input_label" for="category_id">カテゴリ</label>
       <br>
       <select class="text_input_w100" name="category_id" required>
         @foreach($categories as $name => $value)
         <option value="{{$value['id']}}">{{$value['category']}}</option>
         @endforeach
       </select>
       <div>
         @if($errors->has('category_id'))
         <li class=error>{{$errors->first('category_id')}}</li>
         @endif
       </div>
       <br>
       <label class="input_label" for="name">商品名</label>
       <br>
       <input class="text_input_w100" type="text" name="name" required>
       <div>
         @if($errors->has('name'))
         <li class=error>{{$errors->first('name')}}</li>
         @endif
       </div>
       <br>
       <label class="input_label" for="price">価格</label>
       <br>
       <input class="text_input_w100" type="number" name="price" min="0" max="999999999" required>
       <div>
         @if($errors->has('price'))
         <li class=error>{{$errors->first('price')}}</li>
         @endif
       </div>
       <br>
       <label class="input_label" for="image_path">商品画像</label>
       <br>
       <input type="file" id="file" name="image_path" class="form-control">
       <div>
         @if($errors->has('image_path'))
         <li class=error>{{$errors->first('image_path')}}</li>
         @endif
       </div>
       <br>
       <input class="submit_btn" type="submit" value="登録">
     </form>
     <div class="back_btn">
       <a href=" {{ route('admin.index') }}">戻る</a>
     </div>
   </div>
 </body>

 </html>