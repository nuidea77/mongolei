<!DOCTYPE html>
<html>
<body style="margin:0;padding:24px;background:#f8fafc;font-family:Arial,Helvetica,sans-serif;color:#0f172a">
<div style="max-width:560px;margin:0 auto;background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:24px">
    <h2 style="margin:0 0 16px;font-size:18px">{{ $title }}</h2>
    <table style="width:100%;border-collapse:collapse;font-size:14px">
        @foreach ($rows as $label => $value)
            <tr>
                <td style="padding:6px 12px 6px 0;color:#64748b;white-space:nowrap;vertical-align:top">{{ $label }}</td>
                <td style="padding:6px 0">{{ $value }}</td>
            </tr>
        @endforeach
    </table>
    @if (trim($text) !== '')
        <div style="margin-top:16px;padding:12px 14px;background:#f8fafc;border-radius:8px;font-size:14px;line-height:1.5;white-space:pre-wrap">{{ $text }}</div>
    @endif
    <p style="margin:20px 0 0">
        <a href="{{ $link }}" style="display:inline-block;background:#0f172a;color:#fff;text-decoration:none;padding:10px 16px;border-radius:8px;font-size:14px">Open in admin</a>
    </p>
    <p style="margin:16px 0 0;font-size:12px;color:#94a3b8">Press “Reply” to answer the customer directly.</p>
</div>
</body>
</html>
