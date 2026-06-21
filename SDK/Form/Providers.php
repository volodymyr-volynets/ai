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

class Providers extends Base
{
    public $form_link = 'ai_providers';
    public $module_code = 'AI';
    public $title = 'A/I Providers Form';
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
        'features_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\AI\SDK\Model\Provider\Features',
            'details_pk' => ['ai_provfeatu_ai_feature_code'],
            'order' => 35000,
        ],
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\AI\SDK\Model\Provider\Groups',
            'details_pk' => ['ai_provdgrp_ai_group_code'],
            'order' => 35000
        ],
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'features' => ['order' => 200, 'label_name' => 'Features'],
            'groups' => ['order' => 300, 'label_name' => 'Groups'],
        ]
    ];
    public $elements = [
        'top' => [
            'ai_provider_code' => [
                'ai_provider_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'code255', 'percent' => 95, 'required' => true, 'navigation' => true],
                'ai_provider_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'ai_provider_name' => [
                'ai_provider_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100],
            ],
            'features' => [
                'features' => ['container' => 'features_container', 'order' => 100],
            ],
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            'ai_provider_icon' => [
                'ai_provider_icon' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Icon', 'domain' => 'icon', 'null' => true, 'percent' => 50],
                'ai_provider_weight' => ['order' => 2, 'label_name' => 'Weight', 'domain' => 'weight', 'percent' => 25],
                'ai_provider_default' => ['order' => 3, 'label_name' => 'Default', 'type' => 'boolean', 'percent' => 25],
            ],
            'ai_provider_api_key' => [
                'ai_provider_api_key' => ['order' => 1, 'row_order' => 400, 'label_name' => 'API Key', 'domain' => 'encrypted_password', 'null' => true, 'required' => false, 'percent' => 50, 'method' => 'password', 'method_renderer' => 'self::renderFieldValueMethodRenderer'],
                'ai_provider_api_url' => ['order' => 2, 'label_name' => 'URL', 'domain' => 'url', 'null' => true, 'required' => false, 'percent' => 50],
            ],
            'ai_provider_api_model' => [
                'ai_provider_api_model' => ['order' => 1, 'row_order' => 500, 'label_name' => 'Model (API)', 'domain' => 'model', 'null' => true, 'required' => true],
            ]
        ],
        'features_container' => [
            'row1' => [
                'ai_provfeatu_ai_feature_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Feature Code', 'domain' => 'code255', 'null' => true, 'required' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Features::optionsActive', 'onchange' => 'this.form.submit();'],
                'ai_provfeatu_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ]
        ],
        'groups_container' => [
            'row1' => [
                'ai_provdgrp_ai_group_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group Code', 'domain' => 'code255', 'null' => true, 'percent' => 95, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\AI\SDK\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                'ai_provdgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'AI Providers',
        'model' => '\Numbers\AI\SDK\Model\Providers',
        'details' => [
            '\Numbers\AI\SDK\Model\Provider\Features' => [
                'name' => 'AI Provider Features',
                'pk' => ['ai_provfeatu_tenant_id', 'ai_provfeatu_ai_provider_code', 'ai_provfeatu_ai_feature_code'],
                'type' => '1M',
                'map' => ['ai_provider_tenant_id' => 'ai_provfeatu_tenant_id', 'ai_provider_code' => 'ai_provfeatu_ai_provider_code'],
            ],
            '\Numbers\AI\SDK\Model\Provider\Groups' => [
                'name' => 'AI Provider Groups',
                'pk' => ['ai_provdgrp_tenant_id', 'ai_provdgrp_ai_provider_code', 'ai_provdgrp_ai_group_code'],
                'type' => '1M',
                'map' => ['ai_provider_tenant_id' => 'ai_provdgrp_tenant_id', 'ai_provider_code' => 'ai_provdgrp_ai_provider_code'],
            ],
        ]
    ];

    public $loc = [
        'NF.Error.OneProviderDefault' => 'Only one provider can be default!',
    ];

    public function validate(\Object\Form\Base & $form)
    {
        // if key or url is set all required
        if (!empty($form->values['ai_provider_api_key']) || !empty($form->values['ai_provider_api_url'])) {
            $form->validateQuickRequired('ai_provider_api_key');
            $form->validateQuickRequired('ai_provider_api_url');
        }
        if (!empty($form->values['ai_provider_default'])) {
            $primary = \Numbers\AI\SDK\Model\Providers::getStatic([
                'where' => [
                    'ai_provider_tenant_id' => \Tenant::id(),
                    'ai_provider_default' => 1,
                ],
                'pk' => ['ai_provider_code']
            ]);
            unset($primary[$form->values['ai_provider_code']]);
            if (!empty($primary)) {
                $form->error(DANGER, loc('NF.Error.OneProviderDefault', 'Only one provider can be default!'), 'ai_provider_default');
            }
        }
    }

    public function renderFieldValueMethodRenderer(& $form, & $options, & $value, & $neighbouring_values)
    {
        $id = $options['options']['id'];
        $result = [
            'left' => loc('NF.Form.Key', 'Key'),
            'value' => $value,
            'right' => [],
        ];
        $result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.View', 'View'), 'onclick' => "$('#" . $id . "').attr('type', 'input');"]);
        $result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.Copy', 'Copy'), 'onclick' => "Numbers.Form.copyToClipboard($('#" . $id . "').val());"]);
        return \HTML::inputGroup($result);
    }
}
