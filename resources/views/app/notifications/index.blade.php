@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between;">
                <h4 class="card-title">
                    <i class="icon ion-md-notifications"></i> قائمة الإشعارات
                </h4>

                <!-- Button to go to the create notification page -->
                <a href="{{ route('notifications') }}" class="btn btn-primary">
                    <i class="icon ion-md-create"></i>  إضافة إشعار جديد لكل المستخدمين
                </a>
            </div>

            <div class="container">
                <h3>الإشعارات</h3>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>العنوان</th>
                            <th>الرسالة</th>
                            <th>تاريخ الإنشاء</th>
                            <th>العمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($notifications as $notification)
                            @php
                                $notificationData = json_decode($notification->data);
                            @endphp
                            <tr>
                                <td>{{ $notificationData->title ?? 'لا يوجد عنوان' }}</td>
                                <td>{{ $notificationData->message ?? 'لا توجد رسالة' }}</td>
                                <td>{{ \Carbon\Carbon::parse($notification->created_at)->locale('ar')->translatedFormat('l, d M Y') }}</td>
                              <td style="display: flex; justify-content: flex-start; gap: 5px;">
    <!-- زر العرض -->
    <a href="{{ route('notifications.show', $notification->id) }}" class="btn   btn-info" title="عرض">
        <i class="icon ion-md-eye"></i>  
    </a>

    <!-- نموذج الحذف -->
    <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn   btn-danger" onclick="return confirm('هل أنت متأكد؟')" title="حذف">
            <i class="icon ion-md-trash"></i>  
        </button>
    </form>
</td>


                            </tr>
                        @endforeach
                    </tbody>
                </table>
                      <div class="d-flex justify-content-center">
        {{ $notifications->links() }}
    </div>
            </div>
        </div>
    </div>
</div>
@endsection
