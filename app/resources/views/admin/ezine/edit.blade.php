@extends('layout.app')
@section('title', 'メルマガ 編集')
@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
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

<div class="container">

	<h4>熟睡アラーム　メルマガ編集</h4>


	<form action="{{ route('admin.ezine.update') }}" enctype="multipart/form-data" method="post" id="form1">
		@csrf

		<input type="hidden" name="type" value="2">
        {{-- 配信日時 --}}
        <div class="mb-3">
            <label class="form-label">配信日時</label>
            <div class="d-flex">
                <div class="col-1 me-2">
                    <input type="text" name="year" class="form-control" value="{{ old('year', $p['template']['send_date']->format('Y')) }}">
                </div>
                <div class="col-1 me-2">
                    <input type="text" name="month" class="form-control" value="{{ old('month', $p['template']['send_date']->format('n')) }}">
                </div>
                <div class="col-1 me-2">
                    <input type="text" name="day" class="form-control" value="{{ old('day', $p['template']['send_date']->format('j')) }}">
                </div>
                <div class="d-flex align-items-center">
                    <input type="text" name="time" class="form-control me-2" value="{{ old('day', $p['template']['send_date']->format('G')) }}"><span>時</span>
                </div>
            </div>
        </div>

        {{-- メール編集 --}}
        <div class="mb-3">
            <label class="form-label">メール編集</label>
        </div>



		{{-- 件名 --}}
	    <label>件名：</label>
	    <div class="mb-3">
		    <input type="text" name="subject" class="form-control" value="{{ old('subject', $p['template']['title']) }}" style="width: 100%;"><br><br>
        </div>

	    <label>本文：</label>
		<div class="mb-3">
		    <textarea name="editor" id="editor" class="form-control">{{ old('editor', $p['template']['context']) }}</textarea><br><br>
		</div>

        {{-- テストメールアドレス + テスト配信ボタン --}}
        <div class="mb-3 row">
            <div class="col-md-8">
                <input type="email" name="test_email" class="form-control" placeholder="テストメールアドレス">
            </div>
            <div class="col-md-4">
                <button type="button" id="btnTestSend" class="btn btn-secondary w-100">
                    テスト配信
                </button>
            </div>
        </div>

		<div class="col text-center border-top border-2" style="padding-top:20px;">
			<button type="button" class="btn btn-danger" id="btnRegist">　更新　</button>
			<button type="reset" class="btn btn-outline-secondary" onclick="location.href='{{ route('admin.ezine.index') }}'">キャンセル</button>
		</div>

	</form>
</div>

<script src="{{ asset('js/tinymce/tinymce.min.js', true) }}" referrerpolicy="origin"></script>

<script>

const example_image_upload_handler = (blobInfo, progress) => new Promise((resolve, reject) => {
  const xhr = new XMLHttpRequest();
  xhr.withCredentials = false;
  xhr.open('POST', "{{ route('api.ezine.uploadimg') }}");

  xhr.upload.onprogress = (e) => {
    progress(e.loaded / e.total * 100);
  };

  xhr.onload = () => {
    if (xhr.status === 403) {
      reject({ message: 'HTTP Error: ' + xhr.status, remove: true });
      return;
    }

    if (xhr.status < 200 || xhr.status >= 300) {
      reject('HTTP Error: ' + xhr.status);
      return;
    }

    const json = JSON.parse(xhr.responseText);

    if (!json || typeof json.location != 'string') {
      reject('Invalid JSON: ' + xhr.responseText);
      return;
    }

    resolve(json.location);
  };

  xhr.onerror = () => {
    reject('Image upload failed due to a XHR Transport error. Code: ' + xhr.status);
  };

  const formData = new FormData();
  formData.append('file', blobInfo.blob(), blobInfo.filename());
  console.log('append');

  


  xhr.send(formData);
});

        tinymce.init({
            selector: '#editor',
            plugins: 'image link code',
            toolbar: 'undo redo | fontsize bold italic underline backcolor forecolor align | image link code',
            automatic_uploads: true,
            images_upload_handler: example_image_upload_handler,
		    relative_urls: false,        // 相対URLを使わない
		    remove_script_host: false,   // ホスト部分を削除しない
		    convert_urls: false,         // URLの変換を無効化
		    entity_encoding: "raw"
        });




$(function() {

	$('#btnRegist').on('click', () => {

		const r = window.confirm('更新してよろしいですか？');
		if (!r) {
			return;
		}

		$('#form1').submit();

	});


	$('#btnTestSend').on('click', () => {


		const r = window.confirm('テスト送信してよろしいですか？');
		if (!r) {
			return;
		}

		const form = document.getElementById('form1');
		const formData = new FormData(form);
	    formData.append('editor', tinymce.activeEditor.getContent());

	    fetch("{{ route('api.ezine.testsend') }}", {
	        method: 'POST',
	        headers: {
	            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
	        },
	        body: formData
	    })
		.then(res => res.json())
		.then(data => {
		    if (data.status === 0) {
		        alert("送信に成功しました！");
		    } else if (data.status === 1) {
		        alert("送信に失敗しました。\n" + (data.message ?? ""));
		    } else {
		        alert("予期しないレスポンスが返ってきました。");
		        console.log(data);
		    }

		})
		.catch(err => {
		    console.error(err);
		    alert("通信エラーが発生しました。");
		});


	});


});
</script>

@endsection

