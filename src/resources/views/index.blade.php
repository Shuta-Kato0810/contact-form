<!DOCTYPE html>　<!--Emmetは覚えていた-->
<html lang="ja">
<head> <!--最初に何をするべきなのかから分からなかった-->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA=Compatible" context="IE=edge" /> <!--これが何か分かっていない-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact-Form</title>

    @extends('layouts.app')

    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" /> <!--他のディレクトリとリンクさせているのは理解できるが、綴りまで覚えられていなかった-->
    @section('css')
    <link rel="stylesheet" href="{{ asset('css/index.css') }}" />
    @endsection

</head>

<body>
    <header class="header">
        <div class="header__inner"> <!--これがどうして必要だったのか確認-->
            <a class="header__logo" href="/"> <!-- "/"とは何か？-->
                Contact Form
            </a>
        </div>
    </header>

    <main>

    @section('content')

        <div class="contact-form__content">
            <div class="contact-form__heading">
                <h2>お問い合わせ</h2>
            </div>
            <form class="form" action="/contacts/confirm" method="post"><!--入力項目なので、Formとクラス名付け-->
                @csrf
                <div class="form__group">
                    <div class="form__group-title">
                        <span class="form__label--item">お名前</span> <!--タイトルや重要な文章は＜P>でなく<SPAN>を使う-->
                        <span class="form__label--required">必須</span>
                    </div>
                    <div class="form__group--content">
                        <div class="form__input--text">
                            <input type="text" name="name" placeholder="テスト太郎" value="{{ old('name') }}" />
                        </div>
                        <div class="form__error">
                            @error('name')
                            {{ $message }}
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form__group">
                    <div class="form__group-title">
                        <span class="form__group--item">メールアドレス</span>
                        <span class="form__label__required">必須</span>
                        <!---required 「必須」なのでこのクラス名だと思われる-->
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--text">
                            <input type="email" name="email" placeholder="text@example.com" value="{{ old('email') }}" />
                        </div>
                        <div class="form__error">
                            @error('email')
                            {{ $message }}
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form__group">
                    <div class="form__group-title">
                        <span class="form__label--item">電話番号</span>
                        <span class="for,__label--required">必須</span>
                    </div>
                    <div class="form__group--content">
                        <div class="form__input--text">
                            <input type="tel" name="09012345678" value="{{ old('tel') }}" />
                        </div>
                        <div class="form__error">
                            @error('tel')
                            {{ $message }}
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form__group">
                    <div class="form__group-tetle">
                        <span class="form__label--item">お問い合わせ内容</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--textarea">
                            <textarea name="content" placeholder="資料をいただきたいです">{{ old('content') }}</textarea>
                            <!--なぜinputタグでないのか-->
                        </div>
                    </div>
                </div>

                <div class="form__button">
                    <button class="form__button-submit" type="submit">送信</button>
                </div>
            </form>
        </div>
        @endsection
    </main>
</body>

</html>