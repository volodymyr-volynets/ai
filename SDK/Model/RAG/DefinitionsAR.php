<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Model\RAG;

use Object\ActiveRecord;

class DefinitionsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Definitions::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_ragdefin_tenant_id','ai_ragdefin_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_ragdefin_tenant_id = null {
        get => $this->ai_ragdefin_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_ragdefin_tenant_id', $value);
            $this->ai_ragdefin_tenant_id = $value;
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
    public string|null $ai_ragdefin_code = null {
        get => $this->ai_ragdefin_code;
        set {
            $this->setFullPkAndFilledColumn('ai_ragdefin_code', $value);
            $this->ai_ragdefin_code = $value;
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
    public string|null $ai_ragdefin_name = null {
        get => $this->ai_ragdefin_name;
        set {
            $this->setFullPkAndFilledColumn('ai_ragdefin_name', $value);
            $this->ai_ragdefin_name = $value;
        }
    }

    /**
     * Default
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $ai_ragdefin_default = null {
        get => $this->ai_ragdefin_default;
        set {
            $this->setFullPkAndFilledColumn('ai_ragdefin_default', $value);
            $this->ai_ragdefin_default = $value;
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
    public string|null $ai_ragdefin_ai_ragtype_code = null {
        get => $this->ai_ragdefin_ai_ragtype_code;
        set {
            $this->setFullPkAndFilledColumn('ai_ragdefin_ai_ragtype_code', $value);
            $this->ai_ragdefin_ai_ragtype_code = $value;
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
    public string|null $ai_ragdefin_description = null {
        get => $this->ai_ragdefin_description;
        set {
            $this->setFullPkAndFilledColumn('ai_ragdefin_description', $value);
            $this->ai_ragdefin_description = $value;
        }
    }

    /**
     * Order
     *
     *
     *
     * {domain{order}}
     *
     * @var int|null Domain: order Type: integer
     */
    public int|null $ai_ragdefin_order = 0 {
        get => $this->ai_ragdefin_order;
        set {
            $this->setFullPkAndFilledColumn('ai_ragdefin_order', $value);
            $this->ai_ragdefin_order = $value;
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
    public int|null $ai_ragdefin_inactive = 0 {
        get => $this->ai_ragdefin_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_ragdefin_inactive', $value);
            $this->ai_ragdefin_inactive = $value;
        }
    }
}
