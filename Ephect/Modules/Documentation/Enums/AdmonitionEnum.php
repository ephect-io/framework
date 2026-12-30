<?php

namespace Ephect\Modules\Documentation\Enums;

enum AdmonitionEnum: string
{
    case NOTE = 'Note';
    case IMPORTANT = 'Important';
    case INFO = 'Info';
    case TIP = 'Tip';
    case WARNING = 'Warning';
    case ERROR = 'Error';
}
