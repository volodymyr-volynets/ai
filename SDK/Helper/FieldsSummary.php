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

class FieldsSummary
{
    /**
     * Generate summary of fields in text format
     *
     * @param array $fields
     * @return string
     */
    public static function text(array $fields): string
    {
        $result = [];
        foreach ($fields as $k => $v) {
            $result[] = $k . ': ' . $v;
        }
        return implode("\n", $result);
    }

    /**
     * Generate summary of fields in HTML format
     *
     * @param array $fields
     * @return string
     */
    public static function HTML(array $fields): string
    {
        $result = '<table class="table table-striped">';
        $result .= '<tr>';
        $result .= '<th width="1%">#</th>';
        $result .= '<th width="35%">' . loc('NF.Form.Field', 'Field') . '</th>';
        $result .= '<th width="64%">' . loc('NF.Form.Value', 'Value') . '</th>';
        $result .= '<tr>';
        $counter = 1;
        foreach ($fields as $k => $v) {
            $result .= '<tr>';
            $result .= '<th width="1%">' . $counter . '.</th>';
            $result .= '<th width="35%">' . $k . '</th>';
            $result .= '<td width="64%">' . $v . '</td>';
            $result .= '<tr>';
            $counter++;
        }
        $result .= '</table>';
        return $result;
    }
}
