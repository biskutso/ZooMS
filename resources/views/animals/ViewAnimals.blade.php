@extends('animals.index')

@section('containerClass', 'container-wide')

@section('content')
    <h2>Animals List</h2>

    @if(session('success'))
        <div class="message" id="successMessage">
            <span>{{ session('success') }}</span>
            <button class="close-btn" onclick="closeMessage()">×</button>
        </div>
    @endif

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Species</th>
            <th>Age</th>
            <th>Habitat</th>
            <th>Action</th>
        </tr>

        @foreach($animals as $animal)
        <tr>
            <td>{{ $animal->id }}</td>
            <td>{{ $animal->name }}</td>
            <td>{{ $animal->species }}</td>
            <td>{{ $animal->age }}</td>
            <td>{{ $animal->habitat }}</td>
            <td>
                <a href="{{ route('animals.show', $animal->id) }}" class="btn">View</a>
                <a href="{{ route('animals.edit', $animal->id) }}" class="btn btn-edit">Edit</a>
                <button type="button" class="btn btn-delete"
                    onclick="openDeleteModal('{{ $animal->id }}', '{{ $animal->name }}')">
                    Delete
                </button>
            </td>
        </tr>
        @endforeach
    </table>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" style="
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.35);
        z-index: 999;
        align-items: center;
        justify-content: center;
    ">
        <div style="
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e4e8e4;
            padding: 28px 32px;
            width: 100%;
            max-width: 400px;
            margin: 0 16px;
        ">
            <div style="
                width: 44px; height: 44px;
                background: #fff1f1;
                border-radius: 50%;
                display: flex; align-items: center; justify-content: center;
                margin: 0 auto 16px;
            ">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="#991b1b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/>
                </svg>
            </div>

            <p style="text-align:center; font-size:16px; font-weight:600; color:#1a1a1a; margin-bottom:6px;">
                Delete animal?
            </p>
            <p style="text-align:center; font-size:13px; color:#5a725a; margin-bottom:24px;">
                <strong id="modalAnimalName"></strong> will be permanently removed.
                This action cannot be undone.
            </p>

            <div style="display:flex; gap:10px;">
                <button onclick="closeDeleteModal()" style="
                    flex: 1; padding: 9px;
                    border-radius: 7px;
                    border: 1px solid #d4dcd4;
                    background: #f4f6f4;
                    font-size: 13px; font-weight: 500;
                    color: #4a5e4a; cursor: pointer;
                ">Cancel</button>

                <form id="deleteForm" method="POST" style="flex: 1;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="
                        width: 100%; padding: 9px;
                        border-radius: 7px;
                        border: none;
                        background: #991b1b;
                        font-size: 13px; font-weight: 500;
                        color: #fff; cursor: pointer;
                    ">Yes, delete</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(id, name) {
            document.getElementById('modalAnimalName').textContent = name;
            document.getElementById('deleteForm').action = '/animals/' + id;
            const modal = document.getElementById('deleteModal');
            modal.style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        // Close when clicking the backdrop
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
    </script>
@endsection