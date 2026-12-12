<?php

return [
    /*
     * Control Overwriting UTM Parameters (default: false)
     *
     * Decide how new UTM parameters should behave during an active session:
     *
     * - Enabled (true): Incoming UTM parameters overwrite matching session values.
     * - Disabled (false): The visitor's original UTM parameters stay intact for the session.
     */
    'override_utm_parameters' => false,

    /*
     * Session Key for UTM Parameters (default: 'utm')
     *
     * The session key used to store and read UTM parameters. If your app
     * already uses 'utm' for something else, feel free to change this to
     * any string key that fits your project.
     */
    'session_key' => 'utm',

    /*
     * Allowed UTM Parameters
     *
     * Only parameters listed here are captured and stored in the session.
     * Any key without the 'utm_' prefix is ignored, even if listed below.
     *
     * Example: To only keep the classic trio (source, medium, and campaign):
     *
     * 'allowed_utm_parameters' => [
     *     'utm_source',
     *     'utm_medium',
     *     'utm_campaign',
     * ],
     */
    'allowed_utm_parameters' => [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'utm_campaign_id',
    ],

    /*
     * Maximum Parameter Value Length (default: 255)
     *
     * Incoming UTM values are trimmed and truncated to this character length
     * before being stored in the session, helping prevent oversized payloads
     * or session bloat. Set to null to disable length truncation.
     */
    'max_value_length' => 255,
];
