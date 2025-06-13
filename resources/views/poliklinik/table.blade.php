@foreach ($datapoli as $poli)
<tr>
    <td><input type="checkbox" class="row-checkbox" name="selected[]" value="{{ $poli->id }}"></td>
    <td>{{ $poli->nama_poli }}</td>
</tr>
@endforeach
