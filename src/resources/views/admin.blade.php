<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Form</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>
    <div class="contact-form__header">
        <header class="contact-form__heading">
            <h1>FashionablyLate</h1>
        </header>
        <div class="contact-form__logout">
            logout
        </div>
    </div>

    <main>
        <div class="contact-form__admin">
            <h2>Admin</h2>
        </div>

        <div class="contact-form__admin-main">
            <div class="contact-form__admin-inner">
                <form class="contact-form__admin-form" action="/admin" method="get">
                    <div class="contact-form__admin-search">
                        <input type="text" name="keyword" placeholder="名前やメールアドレスを入力してください"
                            value="{{ request('keyword') }}">
                        <select name="gender">
                            <option value="" selected hidden>性別</option>
                            <option value="1" {{ request('gender') == 1 ? 'selected' : '' }}>
                                男性</option>
                            <option value="2" {{ request('gender') == 2 ? 'selected' : '' }}>
                                女性</option>
                            <option value="3" {{ request('gender') == 3 ? 'selected' : '' }}>
                                その他</option>
                        </select>
                        <select name="category_id">
                            <option value="" selected hidden>お問い合わせの種類</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->content }}
                                </option>
                            @endforeach
                        </select>
                        <input type="date" name="date" value="{{ request('date') }}">
                        <button type="submit" class="button-search">検索</button>
                        <a href="/reset" class="button-reset">リセット</a>
                    </div>
                </form>

                <div class="contact-form__export-page">
                    <a href="/export" class="button-export">エクスポート</a>
                    <div class="pagination">
                        {{ $contacts->links('vendor.pagination.pagination') }}
                    </div>
                </div>

                <table class="contact-form__admin-table">
                    <thead>
                        <tr>
                            <th>お名前</th>
                            <th>性別</th>
                            <th>メールアドレス</th>
                            <th>お問い合わせの種類</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($contacts as $contact)
                            <tr>
                                <td>{{ $contact->last_name }} {{ $contact->first_name }}</td>

                                <td>
                                    @if ($contact->gender == 1)
                                        男性
                                    @elseif($contact->gender == 2)
                                        女性
                                    @else
                                        その他
                                    @endif
                                </td>

                                <td>{{ $contact->email }}</td>

                                <td>{{ $contact->category->content }}</td>

                                <td>
                                    <a href="/admin?detail={{ $contact->id }}" class="button-detail">詳細</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if (request('detail'))
                    @php
                        $target = $contacts->firstWhere('id', request('detail'));
                    @endphp

                    <div class="modal" style="display:flex;">
                        <div class="modal__content">
                            <a href="/admin" class="modal-close">×</a>

                            <div class="modal-row">
                                <div class="modal-label">お名前</div>
                                <div class="modal-value">{{ $target->last_name }} {{ $target->first_name }}</div>
                            </div>

                            <div class="modal-row">
                                <div class="modal-label">性別</div>
                                <div class="modal-value">
                                    @if ($target->gender == 1)
                                        男性
                                    @elseif($target->gender == 2)
                                        女性
                                    @else
                                        その他
                                    @endif
                                </div>
                            </div>

                            <div class="modal-row">
                                <div class="modal-label">メールアドレス</div>
                                <div class="modal-value">{{ $target->email }}</div>
                            </div>

                            <div class="modal-row">
                                <div class="modal-label">電話番号</div>
                                <div class="modal-value">{{ $target->tel }}</div>
                            </div>

                            <div class="modal-row">
                                <div class="modal-label">住所</div>
                                <div class="modal-value">{{ $target->address }}</div>
                            </div>

                            <div class="modal-row">
                                <div class="modal-label">建物名</div>
                                <div class="modal-value">{{ $target->building }}</div>
                            </div>

                            <div class="modal-row">
                                <div class="modal-label">お問い合わせの種類</div>
                                <div class="modal-value">{{ $target->category->content }}</div>
                            </div>

                            <div class="modal-row">
                                <div class="modal-label">お問い合わせ内容</div>
                                <div class="modal-value">{{ $target->detail }}</div>
                            </div>

                            <form action="/admin/delete" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $target->id }}">
                                <a href="/admin?confirm={{ $target->id }}" class="button-delete">削除</a>
                            </form>
                        </div>

                    </div>
            </div>
            @endif

            @if (request('confirm'))
                @php
                    $target = \App\Models\Contact::find(request('confirm'));
                @endphp

                <div class="modal" style="display:flex;">
                    <div class="modal__content">
                        <a href="/admin" class="modal-close">×</a>

                        <h3>本当に削除しますか？</h3>

                        <p>{{ $target->last_name }} {{ $target->first_name }} さんのデータを削除します。</p>

                        <div class="delete-modal__button">
                            <form action="/admin/delete" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $target->id }}">
                                <button type="submit" class="delete-modal__button-delete">削除する</button>
                            </form>
                            <a href="/admin" class="delete-modal__button-cancel">キャンセル</a>
                        </div>
                    </div>
                </div>
            @endif

        </div>
        </div>
    </main>
</body>

</html>
