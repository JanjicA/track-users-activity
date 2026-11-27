<?php

declare(strict_types=1);

enum ActionType: string
{
    case Registration = 'registration';
    case Login = 'login';
    case Logout = 'logout';
    case ViewPage = 'view-page';
    case ButtonClick = 'button-click';
}
