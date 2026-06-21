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

class TypesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Types::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_ragtype_tenant_id','ai_ragtype_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_ragtype_tenant_id = null {
        get => $this->ai_ragtype_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_tenant_id', $value);
            $this->ai_ragtype_tenant_id = $value;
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
    public string|null $ai_ragtype_code = null {
        get => $this->ai_ragtype_code;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_code', $value);
            $this->ai_ragtype_code = $value;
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
    public string|null $ai_ragtype_name = null {
        get => $this->ai_ragtype_name;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_name', $value);
            $this->ai_ragtype_name = $value;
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
    public string|null $ai_ragtype_description = null {
        get => $this->ai_ragtype_description;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_description', $value);
            $this->ai_ragtype_description = $value;
        }
    }

    /**
     * Model
     *
     *
     *
     * {domain{model}}
     *
     * @var string|null Domain: model Type: varchar
     */
    public string|null $ai_ragtype_model = null {
        get => $this->ai_ragtype_model;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_model', $value);
            $this->ai_ragtype_model = $value;
        }
    }

    /**
     * ID Field Code
     *
     *
     *
     * {domain{field_code}}
     *
     * @var string|null Domain: field_code Type: varchar
     */
    public string|null $ai_ragtype_id_field_code = null {
        get => $this->ai_ragtype_id_field_code;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_id_field_code', $value);
            $this->ai_ragtype_id_field_code = $value;
        }
    }

    /**
     * Key Field Code
     *
     *
     *
     * {domain{field_code}}
     *
     * @var string|null Domain: field_code Type: varchar
     */
    public string|null $ai_ragtype_key_field_code = null {
        get => $this->ai_ragtype_key_field_code;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_key_field_code', $value);
            $this->ai_ragtype_key_field_code = $value;
        }
    }

    /**
     * Content Field Code
     *
     *
     *
     * {domain{field_code}}
     *
     * @var string|null Domain: field_code Type: varchar
     */
    public string|null $ai_ragtype_content_field_code = null {
        get => $this->ai_ragtype_content_field_code;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_content_field_code', $value);
            $this->ai_ragtype_content_field_code = $value;
        }
    }

    /**
     * Embeddings Field Code
     *
     *
     *
     * {domain{field_code}}
     *
     * @var string|null Domain: field_code Type: varchar
     */
    public string|null $ai_ragtype_embeddings_field_code = null {
        get => $this->ai_ragtype_embeddings_field_code;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_embeddings_field_code', $value);
            $this->ai_ragtype_embeddings_field_code = $value;
        }
    }

    /**
     * Is RAG
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_ragtype_is_rag = 0 {
        get => $this->ai_ragtype_is_rag;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_is_rag', $value);
            $this->ai_ragtype_is_rag = $value;
        }
    }

    /**
     * Fetch Counter
     *
     *
     *
     * {domain{counter}}
     *
     * @var int|null Domain: counter Type: integer
     */
    public int|null $ai_ragtype_fetch_counter = 5 {
        get => $this->ai_ragtype_fetch_counter;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_fetch_counter', $value);
            $this->ai_ragtype_fetch_counter = $value;
        }
    }

    /**
     * Fetch Definition
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ai_ragtype_fetch_definition = 0 {
        get => $this->ai_ragtype_fetch_definition;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_fetch_definition', $value);
            $this->ai_ragtype_fetch_definition = $value;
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
    public int|null $ai_ragtype_inactive = 0 {
        get => $this->ai_ragtype_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_ragtype_inactive', $value);
            $this->ai_ragtype_inactive = $value;
        }
    }
}
