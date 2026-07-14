<table>
    <thead>
        <tr>
            <th style="background-color: #377dff; color: #ffffff; font-weight: bold;">SL</th>
            <th style="background-color: #377dff; color: #ffffff; font-weight: bold;">Admin Name</th>
            <th style="background-color: #377dff; color: #ffffff; font-weight: bold;">Action</th>
            <th style="background-color: #377dff; color: #ffffff; font-weight: bold;">Module</th>
            <th style="background-color: #377dff; color: #ffffff; font-weight: bold;">IP Address</th>
            <th style="background-color: #377dff; color: #ffffff; font-weight: bold;">Date & Time</th>
        </tr>
    </thead>
    <tbody>
    @foreach($logs as $key => $log)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $log->admin ? $log->admin->name : 'Deleted Admin' }}</td>
            <td>{{ strtoupper($log->action) }}</td>
            <td>{{ $log->module }}</td>
            <td>{{ $log->ip }}</td>
            <td>{{ $log->created_at->format('d M Y, h:i A') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>