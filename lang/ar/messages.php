<?php

return [
    'registered' => 'تم إنشاء الحساب بنجاح.',
    'logged_in'  => 'تم تسجيل الدخول بنجاح.',
    'logged_out' => 'تم تسجيل الخروج بنجاح.',

    //projects
    'project_created' => 'تم إنشاء المشروع بنجاح',
    'project_returned' => 'تم جلب المشروع بنجاح',
    'projects_returned' => 'تم جلب المشروعات بنجاح',
    'project_updated' => 'تم تحديث المشروع بنجاح',
    'project_deleted' => 'تم حذف المشروع بنجاح',

    //teams
    'team_created' => 'تم إنشاء الفريق بنجاح',
    'team_returned'  => 'تم جلب الفريق بنجاح',
    'teams_returned' => 'تم جلب الفرق بنجاح',

    'team_updated' => 'تم تحديث الفريق بنجاح',
    'team_deleted' => 'تم حذف الفريق بنجاح',

    //tasks
    'task_created'  => 'تم إنشاء المهمة بنجاح',
    'task_returned' => 'تمت إعادة المهمة للمراجعة',
    'task_updated' => 'تم تحديث المهمة بنجاح',
    'task_deleted' => 'تم حذف المهمة بنجاح',
    'tasks_retrieved' => 'تم جلب المهام بنجاح',

    'task_status_updated'       => 'تم تحديث حالة المهمة بنجاح',
    'task_progress_updated'     => 'تم تحديث تقدم المهمة بنجاح',
    'invalid_status_transition' => 'لا يمكن نقل المهمة إلى هذه الحالة.',
    'progress_locked'           => 'لا يمكن تغيير التقدم أثناء المراجعة أو بعد اكتمال المهمة.',

    //conversations & messages
    'conversations_retrieved' => 'تم جلب المحادثات بنجاح',
    'conversation_created'    => 'تم إنشاء المحادثة بنجاح.',
    'messages_retrieved' => 'تم جلب الرسائل بنجاح.',
    'message_sent'            => 'تم إرسال الرسالة بنجاح.',
    'marked_as_read'          => 'تم تحديد المحادثة كمقروءة.',
    'deleted_user'            => 'مستخدم محذوف',
    'users_not_in_project'    => 'يجب أن يكون جميع المشاركين أعضاء في المشروع المحدد.',
    'no_shared_project'       => 'يمكنك مراسلة المستخدمين الذين يشاركونك في مشروع واحد على الأقل فقط.',
    'message_updated' => 'تم تعديل الرسالة بنجاح.',
    'message_deleted' => 'تم حذف الرسالة بنجاح.',
    'cannot_delete_message' => 'لا يمكنك حذف هذه الرسالة.',
    'delete_window_expired' => 'يمكنك حذف الرسالة خلال :minutes دقيقة فقط من إرسالها.',
    'conversation_updated' => 'تم تحديث المحادثة بنجاح.',
    'public_channel_locked' => 'لا يمكن إعادة تسمية القناة العامة.',
    'conversation_deleted' => 'تم حذف المحادثة بنجاح.',
    'cannot_delete_conversation' => 'يمكن لمالك المشروع فقط حذف هذه القناة.',
    'public_channel_cannot_be_deleted' => 'لا يمكن حذف القناة العامة.',
    'participants_updated' => 'تم تحديث المشاركين بنجاح.',
    'public_channel_members_locked' => 'أعضاء القناة العامة هم أعضاء المشروع.',
    'only_owner_can_manage_participants' => 'يمكن لمالك المشروع فقط إدارة مشاركي القناة.',

    //meetings
    'meeting_created'              => 'تم إنشاء الاجتماع بنجاح.',
    'not_a_project_member'         => 'يمكنك إنشاء اجتماع في المشاريع التي أنت عضو فيها فقط.',
    'guests_not_in_shared_project' => 'يمكنك دعوة المستخدمين الذين يشاركونك في مشروع واحد على الأقل فقط.',

    'processing_status' => [
        'none'         => 'لا يوجد تسجيل',
        'pending'      => 'في انتظار المعالجة',
        'transcribing' => 'جارٍ تحويل الصوت إلى نص',
        'summarizing'  => 'جارٍ التلخيص',
        'ready'        => 'جاهز',
        'failed'       => 'فشلت المعالجة',
    ],

    'recording_uploaded'           => 'تم رفع التسجيل وبدأت المعالجة.',
    'recording_already_processing' => 'هذا الاجتماع قيد المعالجة بالفعل.',
    'only_organizer_can_upload'    => 'يمكن لمنظم الاجتماع فقط رفع التسجيل.',
    'not_meeting_participant'      => 'ليس لديك صلاحية لعرض نص هذا الاجتماع.',
];
