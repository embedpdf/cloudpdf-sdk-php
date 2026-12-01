<?php

namespace CloudPDF\Types;

enum ChangeItemFormsRepeatDroppedItemReason: string
{
    case NameConflict = "name-conflict";
    case NoField = "no-field";
    case UnsupportedKind = "unsupported-kind";
    case ScriptNotAllowed = "script-not-allowed";
    case UnsupportedAction = "unsupported-action";
}
