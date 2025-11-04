<body>
  {!! $custom_body !!}
  <hr>
  <p><a href="{{ $terms_of_use_url }}">利用規約</a> |<a href="{{ $privacy_policy_url }}">プライバシーポリシー</a> |<a href="{{ $provider_url }}">提供会社情報</a></p>
  <p><img src="{{ route('ezine.track', ['id' => $user_key, 't' => $ezine_id]) }}"></p>
</body>