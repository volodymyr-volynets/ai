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

class FeaturesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Features::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_feature_tenant_id','ai_feature_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_feature_tenant_id = null {
        get => $this->ai_feature_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_feature_tenant_id', $value);
            $this->ai_feature_tenant_id = $value;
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
    public string|null $ai_feature_code = null {
        get => $this->ai_feature_code;
        set {
            $this->setFullPkAndFilledColumn('ai_feature_code', $value);
            $this->ai_feature_code = $value;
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
    public string|null $ai_feature_name = null {
        get => $this->ai_feature_name;
        set {
            $this->setFullPkAndFilledColumn('ai_feature_name', $value);
            $this->ai_feature_name = $value;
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
    public int|null $ai_feature_inactive = 0 {
        get => $this->ai_feature_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_feature_inactive', $value);
            $this->ai_feature_inactive = $value;
        }
    }
}
