@extends('layout.app')
@section('title', 'メルマガ 一覧')
@section('content')

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="container my-4">

    <!-- 上段タイトルとボタン -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>熟睡アラーム　メルマガ配信管理画面</h4>
        <div>
            <a href="{{ route('admin.ezine.create') }}" class="btn btn-primary me-2">新規予約</a>
            <a href="{{ route('admin.ezine.create') }}" class="btn btn-secondary">配信履歴</a>
        </div>
    </div>

    <!-- 配信予定一覧タイトル -->
    <h5 class="h5 mb-2">配信予定一覧</h5>

    <!-- テーブル -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr class="text-center">
                    <th>配信日</th>
                    <th>タイトル</th>
                    <th>編集</th>
                </tr>
            </thead>
            <tbody>
                @foreach($p['data'] as $item)
                    <tr class="text-center">
                        <td>{{ $item->send_date }}</td>
                        <td>{{ $item->title }}</td>
                        <td>
                            <a href="{{ route('admin.ezine.edit', $item->id) }}" class="btn btn-warning btn-sm">編集</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- ページャー -->
    <div class="d-flex justify-content-end mt-3">
        {{ $paginator->links() }}
    </div>

</div>




<script>

</script>

@endsection

