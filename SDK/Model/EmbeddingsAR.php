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

class EmbeddingsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Embeddings::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ai_embedding_tenant_id','ai_embedding_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ai_embedding_tenant_id = null {
        get => $this->ai_embedding_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ai_embedding_tenant_id', $value);
            $this->ai_embedding_tenant_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ai_embedding_code = null {
        get => $this->ai_embedding_code;
        set {
            $this->setFullPkAndFilledColumn('ai_embedding_code', $value);
            $this->ai_embedding_code = $value;
        }
    }

    /**
     * Hash (Sha1)
     *
     *
     *
     * {domain{hash}}
     *
     * @var string|null Domain: hash Type: varchar
     */
    public string|null $ai_embedding_hash_sha1 = null {
        get => $this->ai_embedding_hash_sha1;
        set {
            $this->setFullPkAndFilledColumn('ai_embedding_hash_sha1', $value);
            $this->ai_embedding_hash_sha1 = $value;
        }
    }

    /**
     * Content
     *
     *
     *
     * {domain{content}}
     *
     * @var string|null Domain: content Type: text
     */
    public string|null $ai_embedding_content = null {
        get => $this->ai_embedding_content;
        set {
            $this->setFullPkAndFilledColumn('ai_embedding_content', $value);
            $this->ai_embedding_content = $value;
        }
    }

    /**
     * Embeddings
     *
     *
     *
     *
     *
     * @var mixed Type: vector
     */
    public mixed $ai_embedding_embeddings = null {
        get => $this->ai_embedding_embeddings;
        set {
            $this->setFullPkAndFilledColumn('ai_embedding_embeddings', $value);
            $this->ai_embedding_embeddings = $value;
        }
    }

    /**
     * Total Token Counter
     *
     *
     *
     * {domain{bigcounter}}
     *
     * @var int|null Domain: bigcounter Type: bigint
     */
    public int|null $ai_embedding_total_token_counter = 0 {
        get => $this->ai_embedding_total_token_counter;
        set {
            $this->setFullPkAndFilledColumn('ai_embedding_total_token_counter', $value);
            $this->ai_embedding_total_token_counter = $value;
        }
    }

    /**
     * A/I Model Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_embedding_ai_model_code = null {
        get => $this->ai_embedding_ai_model_code;
        set {
            $this->setFullPkAndFilledColumn('ai_embedding_ai_model_code', $value);
            $this->ai_embedding_ai_model_code = $value;
        }
    }

    /**
     * A/I RAG Type Code
     *
     *
     *
     * {domain{code255}}
     *
     * @var string|null Domain: code255 Type: varchar
     */
    public string|null $ai_embedding_ai_ragtype_code = null {
        get => $this->ai_embedding_ai_ragtype_code;
        set {
            $this->setFullPkAndFilledColumn('ai_embedding_ai_ragtype_code', $value);
            $this->ai_embedding_ai_ragtype_code = $value;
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
    public int|null $ai_embedding_inactive = 0 {
        get => $this->ai_embedding_inactive;
        set {
            $this->setFullPkAndFilledColumn('ai_embedding_inactive', $value);
            $this->ai_embedding_inactive = $value;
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
    public string|null $ai_embedding_inserted_timestamp = null {
        get => $this->ai_embedding_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ai_embedding_inserted_timestamp', $value);
            $this->ai_embedding_inserted_timestamp = $value;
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
    public int|null $ai_embedding_inserted_user_id = null {
        get => $this->ai_embedding_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('ai_embedding_inserted_user_id', $value);
            $this->ai_embedding_inserted_user_id = $value;
        }
    }
}
