<?php

return [
    'registered' => 'Compte créé avec succès.',
    'logged_in'  => 'Connexion réussie.',
    'logged_out' => 'Déconnexion réussie.',

    // projects
    'project_created' => 'Projet créé avec succès',
    'project_returned' => 'Projet récupéré avec succès',
    'projects_returned' => 'Projets récupérés avec succès',
    'project_updated' => 'Projet mis à jour avec succès',
    'project_deleted' => 'Projet supprimé avec succès',

    //teams
    'team_created' => 'Équipe créée avec succès',
    'team_returned'  => 'Équipe récupérée avec succès',
    'teams_returned' => 'Équipes récupérées avec succès',

    'team_updated' => 'Équipe mise à jour avec succès',
    'team_deleted' => 'Équipe supprimée avec succès',

    //tasks
    'task_created'  => 'Tâche créée avec succès',
    'task_returned' => 'Tâche renvoyée pour révision',
    'task_updated' => 'Tâche mise à jour avec succès',
    'task_deleted' => 'Tâche supprimée avec succès',
    'tasks_retrieved' => 'Tâches récupérées avec succès',

    'task_status_updated'       => 'Statut de la tâche mis à jour avec succès',
    'task_progress_updated'     => 'Progression de la tâche mise à jour avec succès',
    'invalid_status_transition' => 'Ce changement de statut n’est pas autorisé.',
    'progress_locked'           => 'La progression ne peut pas être modifiée pendant la révision ou une fois la tâche terminée.',

    //conversations & messages
    'conversations_retrieved' => 'Conversations récupérées avec succès.',
    'conversation_created'    => 'Conversation créée avec succès.',
    'messages_retrieved' => 'Messages récupérés avec succès.',
    'message_sent'            => 'Message envoyé avec succès.',
    'marked_as_read'          => 'Conversation marquée comme lue.',
    'deleted_user'            => 'Utilisateur supprimé',
    'users_not_in_project'    => 'Tous les participants doivent être membres du projet sélectionné.',
    'no_shared_project'       => 'Vous ne pouvez envoyer des messages qu\'aux utilisateurs qui partagent au moins un projet avec vous.',
    'message_updated' => 'Message modifié avec succès.',
    'message_deleted' => 'Message supprimé avec succès.',
    'cannot_delete_message' => 'Vous ne pouvez pas supprimer ce message.',
    'delete_window_expired' => 'Vous ne pouvez supprimer un message que dans les :minutes minutes suivant son envoi.',
    'conversation_updated' => 'Conversation mise à jour avec succès.',
    'public_channel_locked' => 'Le canal public ne peut pas être renommé.',
    'conversation_deleted' => 'Conversation supprimée avec succès.',
    'cannot_delete_conversation' => 'Seul le propriétaire du projet peut supprimer ce canal.',
    'public_channel_cannot_be_deleted' => 'Le canal public ne peut pas être supprimé.',
    'participants_updated' => 'Participants mis à jour avec succès.',
    'public_channel_members_locked' => 'Les membres du canal public suivent les membres du projet.',
    'only_owner_can_manage_participants' => 'Seul le propriétaire du projet peut gérer les participants du canal.',

    //meetings
    'meeting_created'              => 'Réunion créée avec succès.',
    'not_a_project_member'         => 'Vous ne pouvez créer une réunion que dans un projet dont vous êtes membre.',
    'guests_not_in_shared_project' => 'Vous ne pouvez inviter que des utilisateurs qui partagent au moins un projet avec vous.',

    'processing_status' => [
        'none'         => 'Aucun enregistrement',
        'pending'      => 'En attente de traitement',
        'transcribing' => 'Transcription en cours',
        'summarizing'  => 'Résumé en cours',
        'ready'        => 'Prêt',
        'failed'       => 'Échec du traitement',
    ],

    'recording_uploaded'           => 'Enregistrement téléversé, traitement démarré.',
    'recording_already_processing' => 'Cette réunion est déjà en cours de traitement.',
    'only_organizer_can_upload'    => 'Seul l\'organisateur de la réunion peut téléverser l\'enregistrement.',
    'not_meeting_participant'      => 'Vous n\'avez pas l\'autorisation de consulter la transcription de cette réunion.',
];
