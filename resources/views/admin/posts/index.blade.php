@extends('layouts.admin')

@section('title', 'Posts')

@section('content')
    @php
        // After a failed form: "create" or "edit", from the hidden "form" field
        $failed = $errors->any() && in_array(old('form'), ['create', 'edit'])
            ? old('form') : null;
        // The form's address after an error. Otherwise the script sets it.
        $formUrl = $failed === 'edit' && old('post_id')
            ? route('admin.posts.update', old('post_id'))
            : route('admin.posts.store');
    @endphp

    <div class="d-flex justify-content-between mb-3">
        {{-- Search: a GET form, so the words stay in the address (?search=...) --}}
        <form class="d-flex gap-2" method="GET" action="{{ route('admin.posts.index') }}">
            <input class="form-control" type="search" name="search" value="{{ $search }}"
                placeholder="Search titles">
            <button class="btn btn-outline-secondary">Search</button>
        </form>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#postModal">
            <i class="bi bi-plus-lg"></i> Add post
        </button>
    </div>

    {{-- READ: the list of posts --}}
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Written by</th>
                <th>Date</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td>{{ $post->title }}</td>
                    <td>{{ Str::limit($post->description, 60) }}</td>
                    <td>{{ $post->user?->name ?? 'Deleted user' }}</td>
                    <td class="text-nowrap">{{ $post->created_at->format('j M Y') }}</td>
                    <td class="text-end text-nowrap">
                        {{-- The same modal opens, filled with this post's details --}}
                        <button class="btn btn-sm btn-outline-primary"
                            data-bs-toggle="modal" data-bs-target="#postModal"
                            data-url="{{ route('admin.posts.update', $post) }}"
                            data-id="{{ $post->id }}" data-title="{{ $post->title }}"
                            data-description="{{ $post->description }}">
                            Edit
                        </button>
                        <button class="btn btn-sm btn-outline-danger"
                            data-bs-toggle="modal" data-bs-target="#deletePost"
                            data-url="{{ route('admin.posts.destroy', $post) }}"
                            data-title="{{ $post->title }}">
                            Delete
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        {{ $search ? 'No posts match your search.' : 'No posts yet.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $posts->links() }}

    {{-- CREATE and UPDATE: one modal for both "Add post" and "Edit post" --}}
    <div class="modal fade" id="postModal" tabindex="-1" aria-labelledby="postModalTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" method="POST" action="{{ $formUrl }}">
                @csrf
                {{-- POST adds a post, PUT changes one. The script switches it. --}}
                <input type="hidden" name="_method"
                    value="{{ $failed === 'edit' ? 'PUT' : 'POST' }}">
                <input type="hidden" name="form" value="{{ $failed ?? 'create' }}">
                <input type="hidden" name="post_id" value="{{ old('post_id') }}">
                <div class="modal-header">
                    <h5 class="modal-title" id="postModalTitle">
                        {{ $failed === 'edit' ? 'Edit post' : 'Add post' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if ($failed)
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
                    <label class="form-label w-100">Title
                        <input class="form-control" name="title" required maxlength="255"
                            value="{{ $failed ? old('title') : '' }}">
                    </label>
                    <label class="form-label w-100">Description
                        <textarea class="form-control" name="description" rows="6" required
                            >{{ $failed ? old('description') : '' }}</textarea>
                    </label>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    {{-- DELETE: asks before deleting --}}
    <div class="modal fade" id="deletePost" tabindex="-1" aria-labelledby="deletePostTitle"
        aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title" id="deletePostTitle">Delete post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Delete <strong data-field="title"></strong>? This cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Runs after the page and Bootstrap have loaded
        document.addEventListener('DOMContentLoaded', () => {
            const postModal = document.getElementById('postModal');
            const deleteModal = document.getElementById('deletePost');

            // Bootstrap fires "show.bs.modal" just before a modal opens.
            // event.relatedTarget is the button that was clicked.
            postModal.addEventListener('show.bs.modal', (event) => {
                const button = event.relatedTarget;
                if (!button) return; // opened by the code at the bottom, after an error
                const form = postModal.querySelector('form');
                const field = (name) => form.querySelector(`[name="${name}"]`);
                // "Add post" has no data-* attributes, so data.url is undefined
                const data = button.dataset;
                const editing = data.url !== undefined;

                postModal.querySelector('.modal-title').textContent =
                    editing ? 'Edit post' : 'Add post';
                form.action = editing ? data.url : @json(route('admin.posts.store'));
                field('_method').value = editing ? 'PUT' : 'POST';
                field('form').value = editing ? 'edit' : 'create';
                field('post_id').value = data.id ?? '';
                field('title').value = data.title ?? '';
                field('description').value = data.description ?? '';
                postModal.querySelector('.alert')?.remove();
            });

            deleteModal.addEventListener('show.bs.modal', (event) => {
                const button = event.relatedTarget;
                deleteModal.querySelector('form').action = button.dataset.url;
                deleteModal.querySelector('[data-field="title"]').textContent =
                    button.dataset.title;
            });

            // A form failed validation: open the modal again, with the error in it
            @if ($failed)
                bootstrap.Modal.getOrCreateInstance(postModal).show();
            @endif
        });
    </script>
@endsection
