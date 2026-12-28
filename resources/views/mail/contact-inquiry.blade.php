ARC ONEのホームページからお問い合わせがありました。

受付番号: {{ $inquiry->id }}
受付日時: {{ $inquiry->created_at->copy()->setTimezone('Asia/Tokyo')->format('Y年m月d日 H:i') }}（日本時間）
会社名: {!! $inquiry->company_name !!}
お名前: {!! $inquiry->name !!}
メールアドレス: {!! $inquiry->email !!}
電話番号: {!! $inquiry->phone ?: '未入力' !!}

このメールに返信すると、お問い合わせいただいた方に送信されます。
