<?php
// src/Security/Roles.php
namespace App\Security;

final class Roles
{
    // Trabajo
    public const USER_NEW = 'ROLE_ADMIN_USER_NEW';
    public const USER_INDEX  = 'ROLE_ADMIN_USER_INDEX';
    public const USER_DETAIL  = 'ROLE_ADMIN_USER_DETAIL';
    public const USER_EDIT   = 'ROLE_ADMIN_USER_EDIT';
    public const USER_DELETE = 'ROLE_ADMIN_USER_DELETE';

    // Podés seguir agregando por cada entidad admin...
}