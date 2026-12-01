<!-- resources/views/upload.blade.php -->
{{Session::get('success')??''}}
<form action="{{ route('upload.word') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="file" name="word_file">
    <button type="submit">Upload</button>
</form>
