<html lang="ja">
	<head>
		<title>登録情報確認</title>
		<link rel="stylesheet" href="{{ asset('/css/registration/confirm.css') }}">
		<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
	</head>
	<body>
		<div id="container">
			<p class="title">以下の内容で登録します。お間違いないですか？</p>
			<form method="post" action="{{ route('user.registration.completed') }}" enctype="multipart/form-data">
				@csrf
				<div class="input-row">
					<div class="name-input-container">
						<div class="div_w_95">
							<label class="text-label" for="last_name_kana">セイ</label><br>
							<input class="text-area" type="text" value="{{ $registration_data['last_name_kana'] }}" name="last_name_kana" readonly>
						</div>
						<div class="div_w_5"></div>
					</div>
					<div class="name-input-container">
						<div class="div_w_5"></div>
						<div class="div_w_95">
							<label class="text-label" for="first_name_kana">メイ</label><br>
							<input class="text-area" type="text" value="{{ $registration_data['first_name_kana'] }}" name="first_name_kana" readonly>
						</div>
					</div>   
				</div>
				<div class="input-row">
					<div class="name-input-container">
						<div class="div_w_95">
							<label class="text-label" for="last_name_kanji">姓</label><br>
							<input class="text-area" type="text" value="{{ $registration_data['last_name_kanji'] }}" name="last_name_kanji" readonly>
						</div>
						<div class="div_w_5"></div>
					</div>
					<div class="name-input-container">
						<div class="div_w_5"></div>
						<div class="div_w_95">
							<label class="text-label" for="first_name_kanji">名</label><br>
							<input class="text-area" type="text" value="{{ $registration_data['first_name_kanji'] }}" name="first_name_kanji" readonly>
						</div>
					</div>   
				</div>
				<label class="text-label" for="email">メールアドレス</label><br>
				<input class="full-width-input" type="email" value="{{ $registration_data['email'] }}" name="email" readonly>
				<br>
				<input class="submit-button" type="submit" value="登録">
				<input type="hidden" value="{{ $registration_data['password'] }}" name="password" required>
				<div class="back-btn">
				</div>
			</form>
			<form method="GET" action="{{ route('user.registration.index') }}">
				@csrf
				<div class="back-btn">
					<button type="submit">戻る</button>
				</div>
			</form>
		</div>
	</body>
</html>
