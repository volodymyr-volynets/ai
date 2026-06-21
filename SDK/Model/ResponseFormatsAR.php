<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model;

use Object\ActiveRecord;

class ResponseFormatsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = ResponseFormats::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_respform_tenant_id','ai_respform_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_respform_tenant_id = null {
        get => $this->ai_respform_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_respform_tenant_id', $value);
            $this->ai_respform_tenant_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_respform_code = null {
        get => $this->ai_respform_code;
        set {
            $this->setFullPkAndFilledColumn('ai_respform_code', $value);
            $this->ai_respform_code = $value;
        }
    }

    /**
     * Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $ai_respform_name = null {
        get => $this->ai_respform_name;
        set {
            $this->setFullPkAndFilledColumn('ai_respform_name', $value);
            $this->ai_respform_name = $value;
        }
    }

    /**
     * Description
     *
     *
     *
     * {domain{description}}
     *
     * @var string|null Domain: description Type: varchar
     */
    public string|null $ai_respform_description = null {
        get => $this->ai_respform_description;
        set {
            $this->setFullPkAndFilledColumn('ai_respform_description', $value);
            $this->ai_respform_description = $value;
        }
    }

    /**
     * Model (Format)
     *
     *
     *
     * {domain{model}}
     *
     * @var string|null Domain: model Type: varchar
     */
    public string|null $ai_respform_format_model = null {
        get => $this->ai_respform_format_model;
        set {
            $this->setFullPkAndFilledColumn('ai_respform_format_model', $value);
            $this->ai_respform_format_model = $value;
        }
    }

    /**
     * Name (Format)
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ai_respform_format_name = null {
        get => $this->ai_respform_format_name;
        set {
            $this->setFullPkAndFilledColumn('ai_respform_format_name', $value);
            $this->ai_respform_format_name = $value;
        }
    }

    /**
     * Inactive
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_respform_inactive = 0 {
        get => $this->ai_respform_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_respform_inactive', $value);
            $this->ai_respform_inactive = $value;
        }
    }
}
