<html>
    <head>
        <meta charset="UTF-8">
        <title>お知らせ詳細</title>
        <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    </head>
    <body>
        <div id="container">
            <form class="edit_form" action="{{ route('admin.notifications.update', $notification->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form_section">
                    <label for="title" class="input_label">タイトル</label><br>
                    <input class="text_input_w100" type="text" name="title" value="{{ old('title', $notification->title) }}" maxlength="255" required>
                    @error('title')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form_section">
                    <label for="text" class="input_label" >お知らせ内容</label><br>
                    <input class="text_input_w100" type="text" name="text" value="{{ old('text', $notification->text) }}" maxlength="255" required>
                    @error('text')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form_section">
                    <label class="input_label">開始日</label><br>
                    <input class="text_input_w100" type="date" name="start_at" value="{{ old('start_at', $notification->start_at->format('Y-m-d')) }}" required>
                    @error('start_at')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form_section">
                    <label class="input_label">終了日</label><br>
                    <input class="text_input_w100" type="date" name="end_at" value="{{ old('end_at', $notification->end_at->format('Y-m-d')) }}" required>
                    @error('end_at')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div class="update_button">
                    <button type="submit" class="update_btn">更新</button>
                </div>
            </form>
            <div class="back_section">
                <button class="back_btn" type="button" onclick="history.back()">戻る</button>
            </div> 
        </div>
    </body>
</html>