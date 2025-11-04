@extends('layout.app')
@section('title', 'メルマガ 作成')
@section('head')
@include('layout.head')
@endsection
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


<form action="{{ route('admin.ezine.store') }}" enctype="multipart/form-data" method="post" id="form1">
	@csrf

    <label>件名：</label><br>
    <input type="text" name="subject" value="{{ old('subject') }}" style="width: 100%;"><br><br>

    <label>本文：</label><br>
    <textarea name="editor" id="editor">{{ old('body') }}</textarea><br><br>



	<div class="col text-center border-top border-2" style="padding-top:20px;">
		<button type="button" class="btn btn-danger" id="btnRegist">　登録　</button>
		<button type="reset" class="btn btn-outline-secondary" onclick="location.href='{{ route('admin.ezine.index') }}'">キャンセル</button>
	</div>


</form>


<script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/classic/ckeditor.js"></script>

<script>

class MyUploadAdapter {
    constructor( loader ) {
        // CKEditor 5's FileLoader instance.
        this.loader = loader;

        // URL where to send files.
        this.url = "{{ route('api.ezine.uploadimg') }}";
    }

    // Starts the upload process.
    upload() {
        return this.loader.file
            .then( file => new Promise( ( resolve, reject ) => {
                this._initRequest();
                this._initListeners( resolve, reject, file );
                this._sendRequest( file );
            } ) );
    }

    // Aborts the upload process.
    abort() {
        if ( this.xhr ) {
            this.xhr.abort();
        }
    }


    _initRequest() {
        const xhr = this.xhr = new XMLHttpRequest();

        xhr.open( 'POST', this.url ,true);
        xhr.responseType = 'json';
    }


    _initListeners( resolve, reject,file ) {
        const xhr = this.xhr;
        const loader = this.loader;
        const genericErrorText = 'Couldn\'t upload file:' + ` ${ file.name }.`;

        xhr.addEventListener( 'error', () => reject( genericErrorText ) );
        xhr.addEventListener( 'abort', () => reject() );
        xhr.addEventListener( 'load', () => {
            const response = xhr.response;

            if ( !response || response.error ) {
                return reject( response && response.error ? response.error.message : genericErrorText );
            }
            //console.log(response);
            // If the upload is successful, resolve the upload promise with an object containing
            // at least the "default" URL, pointing to the image on the server.
            resolve( {
                default: response.url
            } );
        } );

        if ( xhr.upload ) {
            xhr.upload.addEventListener( 'progress', evt => {
                if ( evt.lengthComputable ) {
                    loader.uploadTotal = evt.total;
                    loader.uploaded = evt.loaded;
                }
            } );
        }
    }

    // Prepares the data and sends the request.
    _sendRequest(file) {
        const data = new FormData();
        //console.log(this.loader.file);
        data.append('upload', file );
    //csrf_token CSRF protection
        //data.append('csrf_token', requestToken);

        this.xhr.send( data );
    }
}
function MyCustomUploadAdapterPlugin( editor ) {
    editor.plugins.get( 'FileRepository' ).createUploadAdapter = ( loader ) => {
        return new MyUploadAdapter( loader );
    };
}

function init_ckeditor(selector,timeout){
    ClassicEditor
        .create( document.querySelector(selector ),{
            extraPlugins: [ MyCustomUploadAdapterPlugin ],
        } )
        .then( editor => {
            console.log( editor );
        } )
        .catch( error => {
            console.error( error );
        } );
}


init_ckeditor('#editor',0);


$(function() {

	$('#btnRegist').on('click', () => {

		const r = window.confirm('登録してよろしいですか？');
		if (!r) {
			return;
		}

		$('#form1').submit();

	});


});
</script>

@endsection

