<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Form;

use Object\Form\Wrapper\Base;

class Models extends Base
{
    public $form_link = 'ai_models';
    public $module_code = 'AI';
    public $title = 'A/I Models Form';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true,
            'back' => true,
            'new' => true,
            'import' => true
        ]
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'tabs' => ['default_row_type' => 'grid', 'order' => 500, 'type' => 'tabs'],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\AI\SDK\Model\Model\Groups',
            'details_pk' => ['ai_modlgrp_ai_group_code'],
            'order' => 35000
        ],
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'groups' => ['order' => 200, 'label_name' => 'Groups'],
        ]
    ];
    public $elements = [
        'top' => [
            'ai_model_code' => [
                'ai_model_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'code255', 'percent' => 95, 'required' => true, 'navigation' => true],
                'ai_model_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ai_model_name' => [
                'ai_model_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100],
            ],
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            'ai_model_ai_provider_code' => [
                'ai_model_ai_provider_code' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Provider', 'domain' => 'code255', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Providers::optionsActive'],
                'ai_model_weight' => ['order' => 2, 'label_name' => 'Weight', 'domain' => 'weight', 'percent' => 10],
                'ai_model_default' => ['order' => 3, 'label_name' => 'Default', 'type' => 'boolean', 'percent' => 5],
                'ai_model_text' => ['order' => 4, 'label_name' => 'Text', 'type' => 'boolean', 'percent' => 5, 'onchange' => 'this.form.submit();'],
                'ai_model_embedding' => ['order' => 5, 'label_name' => 'Embedding', 'type' => 'boolean', 'percent' => 5, 'onchange' => 'this.form.submit();'],
                'ai_model_image' => ['order' => 6, 'label_name' => 'Image', 'type' => 'boolean', 'percent' => 5, 'onchange' => 'this.form.submit();'],
                'ai_model_sound' => ['order' => 7, 'label_name' => 'Sound', 'type' => 'boolean', 'percent' => 5, 'onchange' => 'this.form.submit();'],
                'ai_model_transcript' => ['order' => 8, 'label_name' => 'Transcript', 'type' => 'boolean', 'percent' => 5, 'onchange' => 'this.form.submit();'],
            ],
            'ai_model_provider_name' => [
                'ai_model_provider_name' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Provider Name', 'domain' => 'code', 'null' => true, 'required' => true],
                'ai_model_provider_version' => ['order' => 2, 'label_name' => 'Provider Version', 'domain' => 'version_code', 'null' => true, 'required' => true],
            ],
        ],
        'groups_container' => [
            'row1' => [
                'ai_modlgrp_ai_group_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group Code', 'domain' => 'code255', 'null' => true, 'percent' => 95, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                'ai_modlgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'AI Models',
        'model' => '\Numbers\AI\SDK\Model\Models',
        'details' => [
            '\Numbers\AI\SDK\Model\Model\Groups' => [
                'name' => 'AI Model Groups',
                'pk' => ['ai_modlgrp_tenant_id', 'ai_modlgrp_ai_model_code', 'ai_modlgrp_ai_group_code'],
                'type' => '1M',
                'map' => ['ai_model_tenant_id' => 'ai_modlgrp_tenant_id', 'ai_model_code' => 'ai_modlgrp_ai_model_code'],
            ],
        ]
    ];

    public $loc = [
        'NF.Error.OneModelPerProviderDefault' => 'Only one model per provider can be default!',
    ];

    public function validate(\Object\Form\Base & $form)
    {
        if (!empty($form->values['ai_model_default']) && !empty($form->values['ai_model_ai_provider_code'])) {
            $primary = \Numbers\AI\SDK\Model\Models::getStatic([
                'where' => [
                    'ai_model_tenant_id' => \Tenant::id(),
                    'ai_model_ai_provider_code' => $form->values['ai_model_ai_provider_code'],
                    'ai_model_default' => 1,
                    // per embedding/image type
                    'ai_model_text' => $form->values['ai_model_text'],
                    'ai_model_embedding' => $form->values['ai_model_embedding'],
                    'ai_model_image' => $form->values['ai_model_image'],
                    'ai_model_sound' => $form->values['ai_model_sound'],
                    'ai_model_transcript' => $form->values['ai_model_transcript'],
                ],
                'pk' => ['ai_model_code']
            ]);
            unset($primary[$form->values['ai_model_code']]);
            if (!empty($primary)) {
                $form->error(DANGER, loc('NF.Error.OneModelPerProviderDefault', 'Only one model per provider can be default!'), 'ai_model_default');
            }
        }
    }
}
