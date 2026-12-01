<?php

namespace CloudPDF\Types;

enum AnnotationDraftWidgetLayout: string
{
    case Caption = "caption";
    case Image = "image";
    case CaptionBelow = "caption-below";
    case CaptionAbove = "caption-above";
    case CaptionRight = "caption-right";
    case CaptionLeft = "caption-left";
    case CaptionOver = "caption-over";
}
