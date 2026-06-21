<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Helper;

class SpinningVerbs
{
    /**
     * Spinning verbs
     *
     * @var array
     */
    public static $spinning_verbs = [
        'General Processing' => [
            'Thinking',
            'Processing',
            'Working',
            'Computing',
            'Running',
            'Accomplishing',
            'Actioning',
            'Actualizing',
            'Baking',
            'Brewing',
            'Clauding',
            'Cooking',
            'Doing',
            'Effecting',
            'Hustling',
            'Marinating',
            'Percolating',
            'Shucking',
            'Simmering',
            'Spinning',
            'Stewing',
            'Vibing',
        ],
        'Coding' => [
            'Analyzing',
            'Parsing',
            'Compiling',
            'Executing',
            'Evaluating',
            'Refactoring',
            'Debugging',
            'Linting',
            'Formatting',
            'Testing',
            'Coding',
        ],
        'Data Handling' => [
            'Collecting',
            'Cleaning',
            'Transforming',
            'Visualizing',
            'Modeling',
            'Predicting',
            'Clustering',
            'Classifying',
            'Summarizing',
            'Loading',
            'Reading',
            'Writing',
            'Saving',
            'Fetching',
            'Uploading',
            'Downloading',
            'Indexing',
            'Scanning',
            'Calculating',
            'Churning',
            'Coalescing',
            'Crunching',
            'Reticulating',
            'Smooshing',
        ],
        'Artificial Intelligence' => [
            'Reasoning',
            'Inferring',
            'Synthesizing',
            'Generating',
            'Interpreting',
            'Understanding',
            'Planning',
            'Cerebrating',
            'Cogitating',
            'Considering',
            'Deliberating',
            'Determining',
            'Ideating',
            'Mulling',
            'Musing',
            'Noodling',
            'Pondering',
            'Ruminating',
        ],
        'Networking' => [
            'Connecting',
            'Requesting',
            'Syncing',
            'Querying',
            'Retrieving',
            'Networking',
        ],
        'Security' => [
            'Encrypting',
            'Decrypting',
            'Authenticating',
            'Validating',
            'Hashing',
            'Signing',
            'Verifying',
        ],
        'Search & Discovery' => [
            'Searching',
            'Matching',
            'Filtering',
            'Sorting',
            'Ranking',
            'Crawling',
            'Scraping',
        ],
        'System / DevOps' => [
            'Deploying',
            'Provisioning',
            'Monitoring',
            'Scaling',
            'Migrating',
            'Building',
            'Containerizing',
            'Orchestrating',
        ],
        'Database' => [
            'Inserting',
            'Updating',
            'Deleting',
            'Joining',
            'Caching',
            'Replicating',
        ],
        'Communication' => [
            'Notifying',
            'Broadcasting',
            'Streaming',
            'Publishing',
            'Subscribing',
            'Polling',
            'Listening',
            'Honking',
        ],
        'Media / Content' => [
            'Rendering',
            'Encoding',
            'Decoding',
            'Compressing',
            'Resizing',
            'Transcoding',
            'Converting',
            'Transmuting',
        ],
        'Machine Learning' => [
            'Training',
            'Optimizing',
            'Tokenizing',
            'Embedding',
            'Fine-tuning',
            'Calibrating',
            'Normalizing',
        ],
        'File System' => [
            'Archiving',
            'Extracting',
            'Merging',
            'Splitting',
            'Copying',
            'Moving',
            'Renaming',
            'Schlepping',
        ],
        'Workflow / Orchestration' => [
            'Scheduling',
            'Dispatching',
            'Queueing',
            'Batching',
            'Retrying',
            'Throttling',
            'Bootstrapping',
            'Finagling',
            'Herding',
            'Moseying',
            'Mustering',
            'Puttering',
        ],
        'Image Generation' => [
            'Painting',
            'Drawing',
            'Sketching',
            'Illustrating',
            'Composing',
            'Shading',
            'Blending',
            'Layering',
            'Texturing',
            'Retouching',
            'Conjuring',
            'Crafting',
            'Creating',
            'Forming',
            'Forging',
            'Hatching',
            'Manifesting',
        ],
        'Audio Generation' => [
            'Synthesizing',
            'Mixing',
            'Sampling',
            'Looping',
            'Sequencing',
            'Mastering',
            'Equalizing',
            'Modulating',
            'Harmonizing',
            'Amplifying',
        ],
        'Transcripts' => [
            'Transcribing',
            'Captioning',
            'Dictating',
            'Subtitling',
            'Annotating',
            'Timestamping',
            'Diarizing',
            'Transliterating',
        ],
        'Validation / Quality' => [
            'Sanitizing',
            'Profiling',
            'Benchmarking',
            'Auditing',
            'Inspecting',
        ],
    ];

    /**
     * Spinning verb groups
     *
     * @var array
     */
    public static $spinning_verb_groups = [
        'General Processing',
        'Coding',
        'Data Handling',
        'Artificial Intelligence',
        'Networking',
        'Security',
        'Search & Discovery',
        'System / DevOps',
        'Database',
        'Communication',
        'Media / Content',
        'Machine Learning',
        'File System',
        'Workflow / Orchestration',
        'Image Generation',
        'Audio Generation',
        'Transcripts',
        'Validation / Quality',
    ];


    public static $spinning_paths = [
        'is_image' => [
            'Image Generation' => 3,
            'Media / Content' => 3,
            'Networking' => 3,
        ],
        'is_text' => [
            'General Processing' => 3,
            'Artificial Intelligence' => 3,
            'Machine Learning' => 3,
            'Networking' => 3,
            'Validation / Quality' => 3,
        ],
    ];

    /**
     * Get (static)
     *
     * @param array $options
     * @return array
     */
    public static function getStatic(array $options = []): array
    {
        $result = self::$spinning_verbs;
        $result['__spinning_paths'] = self::$spinning_paths;
        return $result;
    }
}
