<html>
  <head>
    <title>会員登録確認</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  </head>
  <body>
    <div id="container-wider">
      <div class="title">以下の内容で登録します。お間違いないですか？</div>
      <form>
        <div class="inputs">
          <div class="input-container-yoko">
            <div class="input-container">
              <div class="label">セイ</div>  
              <input class="box"></input>  
            </div>  
            <div class="input-container">
              <div class="label">メイ</div>  
              <input class="box"></input>  
            </div>  
          </div>  
          <div class="input-container-yoko">
            <div class="input-container">
              <div class="label">姓</div>  
              <input class="box"></input>  
            </div>  
            <div class="input-container">
              <div class="label">名</div>  
              <input class="box"></input>  
            </div>  
          </div>  
          <div class="input-container">
            <div class="label">メールアドレス</div>  
            <input class="box"></input>  
          </div>  
        </div>  
        <button class="btns btn-submit" type="submit">送信</button>  
        <button class="btns btn-back" type="button">戻る</button>  
      </form>  
    </div>
  </body>
</html>