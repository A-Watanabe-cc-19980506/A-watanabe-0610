 <html>

 <head>
     <title>お知らせ詳細</title>
     <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
     <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
 </head>

 <body>
     <div id="container">
         <form method="post" action="{{ route('admin.notification.update', $notifications->id) }}" enctype="multipart/form-data">
             {{ csrf_field() }}
             <label class="input_label" for="title">タイトル</label>
             <br>
             <input class="text_input_w100" type="text" name="title" value="{{$notifications->title}}" maxlength="255" required>
             <div>
                 @if($errors->has('title'))
                 <li class=error>{{$errors->first('title')}}</li>
                 @endif
             </div>
             <br>
             <label class="input_label" for="text">お知らせ内容</label>
             <br>
             <textarea class="notification_textarea" name="text" maxlength="255" required>{{$notifications->text}}</textarea>
             <div>
                 @if($errors->has('text'))
                 <li class=error>{{$errors->first('text')}}</li>
                 @endif
             </div>
             <br>
             <label class="input_label" for="start_at">開始日</label>
             <br>
             <input class="text_input_w100" type="date" name="start_at" value="{{$notifications['start_at']->format('Y-m-d')}}" required>
             <div>
                 @if($errors->has('start_at'))
                 <li class=error>{{$errors->first('start_at')}}</li>
                 @endif
             </div>
             <br>
             <label class="input_label" for="end_at">終了日</label>
             <br>
             <input class="text_input_w100" type="date" name="end_at" value="{{$notifications['end_at']->format('Y-m-d')}}" required>
             <div>
                 @if($errors->has('end_at'))
                 <li class=error>{{$errors->first('end_at')}}</li>
                 @endif
             </div>
             <br>
             <input class="submit_btn" type="submit" value="更新">
         </form>
         <div class="back_btn">
             <a href="{{ route('admin.notification') }}">戻る</a>
         </div>
     </div>
 </body>

 </html>