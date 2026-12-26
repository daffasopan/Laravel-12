@if (session('success'))
<div style="color: green;">
{{ session('success') }}
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<table border=1>
<!-- tambahkan header disini -->
@foreach($users as $key => $u)
    <tr>
        	<td class="border border-slate-400 px-4 py-2 text-left">{{ $users->firstItem() + $key }}</td>
            <td class="border border-slate-400 px-4 py-2 text-left">{{ $u->name }}</td>
        	<td class="border border-slate-400 px-4 py-2 text-left">{{ $u->email }}</td>
        	<td class="border border-slate-400 px-4 py-2 text-left"><a href="#">Edit</a> <a href="#">Hapus</a></td>
		<!-- sementara link edit dan hapus kita kosongkan dulu -->
    </tr>
@endforeach
</table>

{!! $users->links() !!}