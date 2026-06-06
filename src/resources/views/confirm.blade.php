@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection

@section('content')
    <div class="contact-form__confirm">
        <h2>Confirm</h2>
    </div>
    <form class="form" action="/confirm" method="post">
        @csrf
        <div class="confirm-table">
            <table class="confirm-table__inner">
                <tr class="confirm-table__row">
                    <th class="confirm-table__header">お名前</th>
                    <td class="confirm-table__text">
                        {{ $contact['last_name'] }} {{ $contact['first_name'] }}
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-table__header">性別</th>
                    <td class="confirm-table__text">
                        <span>
                            {{ $contact['gender'] == 1 ? '男性' : ($contact['gender'] == 2 ? '女性' : 'その他') }}
                        </span>
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-table__header">メールアドレス</th>
                    <td class="confirm-table__text">
                        {{ $contact['email'] }}
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-table__header">電話番号</th>
                    <td class="confirm-table__text">
                        {{ $contact['tel_first'] }}-{{ $contact['tel_second'] }}-{{ $contact['tel_third'] }}
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-table__header">住所</th>
                    <td class="confirm-table__text">
                        {{ $contact['address'] }}
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-table__header">建物名</th>
                    <td class="confirm-table__text">
                        {{ $contact['building'] }}
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-table__header">お問い合わせの種類</th>
                    <td class="confirm-table__text">
                        {{
                            $contact['category_id'] == 1 ? '1.商品のお届けについて' :
                            ($contact['category_id'] == 2 ? '2.商品の交換について' :
                            ($contact['category_id'] == 3 ? '3.商品トラブル' :
                            ($contact['category_id'] == 4 ? '4.ショップへのお問い合わせ' : '5.その他' )))
                        }}
                    </td>
                </tr>
                <tr class="confirm-table__row">
                    <th class="confirm-table__header">お問い合わせ内容</th>
                    <td class="confirm-table__text">
                        {!! nl2br(e($contact['detail'])) !!}
                    </td>
                </tr>
            </table>
        </div>
    </form>
    <div class="form__button">
        <form class="form" action="/contacts" method="post">
            @csrf
            <input type="hidden" name="last_name" value="{{ $contact['last_name'] }}" />
            <input type="hidden" name="first_name" value="{{ $contact['first_name'] }}" />
            <input type="hidden" name="gender" value="{{ $contact['gender'] }}" />
            <input type="hidden" name="email" value="{{ $contact['email'] }}" />
            <input type="hidden" name="tel_first" value="{{ $contact['tel_first'] }}" />
            <input type="hidden" name="tel_second" value="{{ $contact['tel_second'] }}" />
            <input type="hidden" name="tel_third" value="{{ $contact['tel_third'] }}" />
            <input type="hidden" name="address" value="{{ $contact['address'] }}" />
            <input type="hidden" name="building" value="{{ $contact['building'] }}" />
            <input type="hidden" name="category_id" value="{{ $contact['category_id'] }}" />
            <input type="hidden" name="detail" value="{{ $contact['detail'] }}" />
            <button class="form__button-submit" type="submit">送信</button>
        </form>
        <button type="button" class="form__button-fix" onclick="history.back()">修正</button>
    </div>
@endsection
