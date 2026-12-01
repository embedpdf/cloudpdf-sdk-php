<?php

namespace CloudPDF\Types;

enum FieldSignatureLockSource: string
{
    case Fieldmdp = "fieldmdp";
    case Lock = "lock";
}
