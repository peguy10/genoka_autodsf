<?php

namespace App\Policies;

use App\Models\Declaration;
use App\Models\User;

class DeclarationPolicy
{
    /**
     * Determine whether the user can view the declaration.
     */
    public function view(User $user, Declaration $declaration): bool
    {
        return $user->id === $declaration->user_id;
    }

    /**
     * Determine whether the user can create declarations.
     */
    public function create(User $user): bool
    {
        return true; // Authenticated users can create declarations
    }

    /**
     * Determine whether the user can update the declaration.
     */
    public function update(User $user, Declaration $declaration): bool
    {
        return $user->id === $declaration->user_id &&
               $declaration->isEditable();
    }

    /**
     * Determine whether the user can delete the declaration.
     */
    public function delete(User $user, Declaration $declaration): bool
    {
        return $user->id === $declaration->user_id &&
               $declaration->isEditable();
    }

    /**
     * Determine whether the user can submit the declaration.
     */
    public function submit(User $user, Declaration $declaration): bool
    {
        return $user->id === $declaration->user_id &&
               $declaration->canBeSubmitted();
    }
}
