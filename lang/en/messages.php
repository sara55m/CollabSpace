<?php

return [
    'registered' => 'Account created successfully.',
    'logged_in'  => 'Logged in successfully.',
    'logged_out' => 'Logged out successfully.',

    //projects
    'project_created'=>'Project Created Successfully',
    'project_returned'=>'Project Returned Successfully',
    'projects_returned'=>'Projects Returned Successfully',
    'project_updated' => 'Project updated successfully.',
    'project_deleted' => 'Project deleted successfully.',

    //teams
    'team_created' => 'Team created successfully.',
    'team_returned'  => 'Team retrieved successfully.',
    'teams_returned' => 'Teams retrieved successfully.',

    'team_updated' => 'Team updated successfully.',
    'team_deleted' => 'Team deleted successfully.',

    //tasks
    'task_created'  => 'Task created successfully',
    'task_returned' => 'Task returned for revision',
    'task_updated' => 'Task updated successfully',
    'task_deleted' => 'Task deleted successfully',
    'tasks_retrieved' => 'Tasks retrieved successfully',

    'task_status_updated'       => 'Task status updated successfully',
    'task_progress_updated'     => 'Task progress updated successfully',
    'invalid_status_transition' => 'This status change is not allowed.',
    'progress_locked'           => 'Progress cannot be changed while the task is in review or done.',

    //conversations & messages
    'conversations_retrieved' => 'Conversations retrieved successfully.',
    'conversation_created'    => 'Conversation created successfully.',
    'messages_retrieved' => 'Messages retrieved successfully.',
    'message_sent'            => 'Message sent successfully.',
    'marked_as_read'          => 'Conversation marked as read.',
    'deleted_user'            => 'Deleted user',
    'users_not_in_project'    => 'All participants must be members of the selected project.',
    'no_shared_project'       => 'You can only message users who share at least one project with you.',
    'message_updated' => 'Message updated successfully.',
    'message_deleted' => 'Message deleted successfully.',
    'cannot_delete_message' => 'You cannot delete this message.',
    'delete_window_expired' => 'You can only delete a message within :minutes minutes of sending it.',
    'conversation_updated' => 'Conversation updated successfully.',
    'public_channel_locked' => 'The public channel cannot be renamed.',
    'conversation_deleted' => 'Conversation deleted successfully.',
    'cannot_delete_conversation' => 'Only the project owner can delete this channel.',
    'public_channel_cannot_be_deleted' => 'The public channel cannot be deleted.',
    'participants_updated' => 'Participants updated successfully.',
    'public_channel_members_locked' => 'The public channel members follow the project members.',
    'only_owner_can_manage_participants' => 'Only the project owner can manage channel participants.',

    //meetings
    'meeting_created'              => 'Meeting created successfully.',
    'not_a_project_member'         => 'You can only create a meeting in a project you are a member of.',
    'guests_not_in_shared_project' => 'You can only invite users who share at least one project with you.',

    'processing_status' => [
        'none'         => 'No recording',
        'pending'      => 'Waiting to process',
        'transcribing' => 'Transcribing',
        'summarizing'  => 'Summarizing',
        'ready'        => 'Ready',
        'failed'       => 'Failed',
    ],

    'recording_uploaded'           => 'Recording uploaded, processing started.',
    'recording_already_processing' => 'This meeting is already being processed.',
    'only_organizer_can_upload'    => 'Only the meeting organizer can upload a recording.',
    'not_meeting_participant'      => 'You are not allowed to view this meeting\'s transcript.',
];
