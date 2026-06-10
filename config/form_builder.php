<?php

/*
|--------------------------------------------------------------------------
| Form Builder — Field Registry
|--------------------------------------------------------------------------
|
| Single source of truth for the drag-and-drop form builder. Every field
| type is declared once here and consumed by:
|   - the palette tiles  (resources/views/components/form-builder/palette.blade.php)
|   - the field-options panel (which config controls to show)
|   - the front-end JS (exposed as JSON) for previews and JSON serialization
|
| "caps" lists the configurable capabilities a field supports. The Field
| Options panel only renders a control when the selected field declares it,
| matching the assignment's per-type rules:
|   placeholder -> Text, Number, Email, Phone, Text Area
|   minmax      -> Text Input, Text Area
|   options     -> Dropdown, Radio Buttons, Checkboxes
|   default     -> Text, Number, Email, Hidden Field
|
| Label, Required and CSS Class apply to every field, so they are always
| shown and are not listed as caps.
|
*/

return [

    'groups' => [
        'input'     => 'Input Fields',
        'choice'    => 'Choice Fields',
        'special'   => 'Date & File',
        'structure' => 'Layout & Structure',
        'location'  => 'Location',
    ],

    'fields' => [
        // Input fields ----------------------------------------------------
        'text'        => ['label' => 'Text Input',    'group' => 'input',     'icon' => 'input',     'caps' => ['placeholder', 'minmax', 'default']],
        'textarea'    => ['label' => 'Text Area',     'group' => 'input',     'icon' => 'textarea',  'caps' => ['placeholder', 'minmax']],
        'number'      => ['label' => 'Number Input',  'group' => 'input',     'icon' => 'hash',      'caps' => ['placeholder', 'default']],
        'email'       => ['label' => 'Email Input',   'group' => 'input',     'icon' => 'mail',      'caps' => ['placeholder', 'default']],
        'phone'       => ['label' => 'Phone Input',   'group' => 'input',     'icon' => 'phone',     'caps' => ['placeholder']],

        // Choice fields ---------------------------------------------------
        'dropdown'    => ['label' => 'Dropdown',      'group' => 'choice',    'icon' => 'list',      'caps' => ['options']],
        'radio'       => ['label' => 'Radio Buttons', 'group' => 'choice',    'icon' => 'radio',     'caps' => ['options']],
        'checkbox'    => ['label' => 'Checkboxes',    'group' => 'choice',    'icon' => 'check',     'caps' => ['options']],

        // Date & file -----------------------------------------------------
        'date'        => ['label' => 'Date Picker',   'group' => 'special',   'icon' => 'calendar',  'caps' => []],
        'file'        => ['label' => 'File Upload',   'group' => 'special',   'icon' => 'upload',    'caps' => []],

        // Structural / layout ---------------------------------------------
        'title'       => ['label' => 'Title',         'group' => 'structure', 'icon' => 'heading',   'caps' => []],
        'description' => ['label' => 'Description',   'group' => 'structure', 'icon' => 'text',      'caps' => []],
        'newline'     => ['label' => 'New Line',      'group' => 'structure', 'icon' => 'newline',   'caps' => []],
        'pagebreak'   => ['label' => 'Page Break',    'group' => 'structure', 'icon' => 'pagebreak', 'caps' => []],
        'hidden'      => ['label' => 'Hidden Field',  'group' => 'structure', 'icon' => 'eye-off',   'caps' => ['default']],

        // Location --------------------------------------------------------
        'state'       => ['label' => 'State',         'group' => 'location',  'icon' => 'pin',       'caps' => []],
        'city'        => ['label' => 'City',          'group' => 'location',  'icon' => 'pin',       'caps' => []],
        'statecity'   => ['label' => 'State & City',  'group' => 'location',  'icon' => 'pin',       'caps' => []],
    ],

];
