<h2 style="text-align:center; font-size:14pt;">DOKUMENTASI RAPAT</h2>

@if($dokumentasi && count($dokumentasi))
    @foreach($dokumentasi as $foto)
        <p style="margin-top:20px;">
            <img src="{{ public_path('storage/'.$foto) }}" style="width:100%; border:1px solid #ddd;">
        </p>
    @endforeach
@else
    <p style="margin-top:10px;">Tidak ada dokumentasi.</p>
@endif
