<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contacts - BizzSmart</title>
    @vite(['resources/css/app.css'])
    <style>
        body { font-family: 'Instrument Sans', system-ui, sans-serif; background: #f7f7fb; color: #1a1a1a; }
        .container { max-width: 900px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 12px; }
        .controls { display:flex; gap:12px; margin-bottom:12px; }
        .btn { padding:10px 16px; border-radius:8px; border:none; cursor:pointer; }
        .btn-primary { background:#2563eb; color:white; }
        .list { margin-top:16px; }
        .list-item { padding:12px; border-bottom:1px solid #eee; display:flex; justify-content:space-between; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Contacts</h1>

        <div class="controls">
            <button class="btn btn-primary" onclick="openCreate()">+ New Contact</button>
            <button class="btn" onclick="fetchContacts()">Refresh</button>
        </div>

        <div id="list" class="list">
            @foreach($contacts ?? [] as $c)
                <div class="list-item">
                    <div>
                        <div style="font-weight:700">{{ $c['name'] ?? 'N/A' }}</div>
                        <div style="font-size:12px; color:#666">{{ $c['phone'] ?? '' }} - {{ $c['type'] ?? '' }}</div>
                    </div>
                    <div>
                        <button class="btn" onclick="editContact({{ $c['id'] }})">Edit</button>
                        <button class="btn" onclick="destroyContact({{ $c['id'] }})">Delete</button>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="height:40px"></div>
    </div>

    <script>
        async function fetchContacts() {
            location.reload();
        }

        function openCreate() {
            const name = prompt('Name');
            if (!name) return;
            const type = prompt('Type (supplier/customer/both)', 'supplier');
            const phone = prompt('Phone', '123456789');

            // Form submission to create endpoint via a form POST
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("contacts.create") }}';

            const token = '{{ csrf_token() }}';
            const inputs = {
                '_token': token,
                'name': name,
                'type': type,
                'phone': phone,
                'location_id': 1
            };

            for (const k in inputs) {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = k;
                inp.value = inputs[k];
                form.appendChild(inp);
            }

            document.body.appendChild(form);
            form.submit();
        }

        function editContact(id) {
            const name = prompt('Name');
            if (!name) return;
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/app/contacts/' + id + '/edit';

            const token = '{{ csrf_token() }}';
            const _method = document.createElement('input');
            _method.type = 'hidden';
            _method.name = '_method';
            _method.value = 'PUT';
            form.appendChild(_method);

            const inputs = {
                '_token': token,
                'name': name
            };

            for (const k in inputs) {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = k;
                inp.value = inputs[k];
                form.appendChild(inp);
            }

            document.body.appendChild(form);
            form.submit();
        }

        function destroyContact(id) {
            if (!confirm('Delete contact?')) return;
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/app/contacts/' + id + '/1/destroy';

            const token = '{{ csrf_token() }}';
            const _method = document.createElement('input');
            _method.type = 'hidden';
            _method.name = '_method';
            _method.value = 'DELETE';
            form.appendChild(_method);

            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = '_token';
            inp.value = token;
            form.appendChild(inp);

            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>
