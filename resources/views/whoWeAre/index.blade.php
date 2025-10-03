@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">من نحن</h1>

    <a href="{{ route('who-we-are.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> إنشاء جديد
    </a>

   <!-- Alerts -->
   @if (session('success'))
   <div class="alert alert-success alert-dismissible fade show" role="alert">
       {{ session('success') }}
       <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
   </div>
   @endif

   @if (session('update'))
   <div class="alert alert-info alert-dismissible fade show" role="alert">
       {{ session('update') }}
       <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
   </div>
   @endif

   @if (session('error'))
   <div class="alert alert-danger alert-dismissible fade show" role="alert">
       {{ session('error') }}
       <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
   </div>
   @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>الوصف</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($whoWeAre as $item)
                <tr>
                    <td>{{ Str::limit($item->description, 50) }}</td>

                    <td>
                        <!-- Show Button -->
                        <a href="{{ route('who-we-are.show', $item->id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>

                        <!-- Edit Button -->
                        <a href="{{ route('who-we-are.edit', $item->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>

                        <!-- Delete Form -->
                        <form action="{{ route('who-we-are.destroy', $item->id) }}" method="POST" class="d-inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination Links -->
    <div class="d-flex justify-content-center">
        {!! $whoWeAre->links() !!} <!-- This will render pagination links -->
    </div>
</div>

<!-- Font Awesome Icons for action buttons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection
