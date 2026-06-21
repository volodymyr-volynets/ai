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

class GroupsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Groups::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_group_tenant_id','ai_group_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_group_tenant_id = null {
        get => $this->ai_group_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_group_tenant_id', $value);
            $this->ai_group_tenant_id = $value;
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
    public string|null $ai_group_code = null {
        get => $this->ai_group_code;
        set {
            $this->setFullPkAndFilledColumn('ai_group_code', $value);
            $this->ai_group_code = $value;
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
    public string|null $ai_group_name = null {
        get => $this->ai_group_name;
        set {
            $this->setFullPkAndFilledColumn('ai_group_name', $value);
            $this->ai_group_name = $value;
        }
    }

    /**
     * Module Code
     *
     *
     *
     * {domain{module_code}}
     *
     * @var string|null Domain: module_code Type: char
     */
    public string|null $ai_group_module_code = null {
        get => $this->ai_group_module_code;
        set {
            $this->setFullPkAndFilledColumn('ai_group_module_code', $value);
            $this->ai_group_module_code = $value;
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
    public int|null $ai_group_inactive = 0 {
        get => $this->ai_group_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_group_inactive', $value);
            $this->ai_group_inactive = $value;
        }
    }

    /**
     * Optimistic Lock
     *
     *
     *
     * {domain{optimistic_lock}}
     *
     * @var string|null Domain: optimistic_lock Type: timestamp
     */
    public string|null $ai_group_optimistic_lock = 'now()' {
        get => $this->ai_group_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('ai_group_optimistic_lock', $value);
            $this->ai_group_optimistic_lock = $value;
        }
    }

    /**
     * Inserted Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $ai_group_inserted_timestamp = null {
        get => $this->ai_group_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_group_inserted_timestamp', $value);
            $this->ai_group_inserted_timestamp = $value;
        }
    }

    /**
     * Inserted User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $ai_group_inserted_user_id = null {
        get => $this->ai_group_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_group_inserted_user_id', $value);
            $this->ai_group_inserted_user_id = $value;
        }
    }

    /**
     * Updated Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $ai_group_updated_timestamp = null {
        get => $this->ai_group_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_group_updated_timestamp', $value);
            $this->ai_group_updated_timestamp = $value;
        }
    }

    /**
     * Updated User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $ai_group_updated_user_id = null {
        get => $this->ai_group_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_group_updated_user_id', $value);
            $this->ai_group_updated_user_id = $value;
        }
    }
}
