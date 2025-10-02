<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Data User</title><style>
table{width:100%;border-collapse:collapse;font-size:12px}th,td{border:1px solid #999;padding:8px;text-align:center}th{background:#ddd}h2{text-align:center;font-family:Arial,Helvetica,sans-serif}
</style></head><body>
<h2>Data User</h2>
<table>
<thead><tr><th>Username</th><th>Role</th></tr></thead>
<tbody>@foreach($users as $u)<tr><td>{{$u->username}}</td><td>{{ucfirst($u->role)}}</td></tr>@endforeach</tbody>
</table>
</body></html>
