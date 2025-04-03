<?php
namespace Dashi\Core;

class Field
{
    /*
     * input_base
     */
    public static function input_base(
        $type,
        $name,
        $value = '',
        $description = '',
        $attrs = array(),
        $template = ''
    )
    {
        if ( ! isset($attrs['style']) && ! isset($attrs['size'])) $attrs['style'] = 'width:100%;';
        $template = $template ?: '<span class="dashi_description">{description}</span>
<input type="{type}" name="{name}" value="{value}" {attr}>';

        return str_replace(
            array(
                '{type}',
                '{name}',
                '{value}',
                '{description}',
                '{attr}',
            ),
            array(
                esc_html($type),
                esc_html($name),
                esc_html($value),
                $description,
                static::array_to_attr($attrs),
            ),
            $template);
    }

    /*
     * input text
     */
    public static function field_text(
        $name,
        $value = '',
        $description = '',
        $attrs = array(),
        $template = ''
    )
    {
        $template = $template ?: '<span class="dashi_description">{description}</span>
<input type="text" name="{name}" value="{value}" {attr}>';
        return static::input_base(
            'text',
            $name,
            $value,
            $description,
            $attrs,
            $template
        );
    }

    /*
     * input password
     */
    public static function field_password(
        $name,
        $value = '',
        $description = '',
        $attrs = array(),
        $template = ''
    )
    {
        $template = $template ?: '<span class="dashi_description">{description}</span>
<input type="password" name="{name}" value="{value}" {attr}>';

        return static::input_base(
            'password',
            $name,
            '', // value
            $description,
            $attrs,
            $template
        );
    }

    /*
     * hidden
     */
    public static function field_hidden(
        $name,
        $value = '',
        $template = '<input type="hidden" name="{name}" value="{value}">'
    )
    {
        if (is_array($value))
        {
            $ret = '';
            foreach ($value as $val)
            {
                $ret .= static::field_hidden($name.'[]', $val);
            }
            return $ret;
        }
        else
        {
            return str_replace(
                array(
                    '{name}',
                    '{value}',
                ),
                array(
                    esc_html($name),
                    esc_html($value),
                ),
                $template);
        }
    }

    /*
     * textarea
     */
    public static function field_textarea(
        $name,
        $value = '',
        $description = '',
        $attrs = array(),
        $template = ''
    )
    {
        if ( ! isset($attrs['style']) && ! isset($attrs['cols'])) $attrs['style'] = 'width:100%;';
        if ( ! isset($attrs['rows'])) $attrs['rows'] = '6';

        $template = $template ?: '<span class="dashi_description">{description}</span>
<textarea name="{name}" {attr}>{value}</textarea>';

        return str_replace(
            array(
                '{name}',
                '{value}',
                '{description}',
                '{attr}',
            ),
            array(
                esc_html($name),
                esc_html($value),
                $description,
                static::array_to_attr($attrs),
            ),
            $template);
    }

    /*
     * select
     */
    public static function field_select(
        $name,
        $value = '',
        $options = array(),
        $description = '',
        $attrs = array(),
        $template = ''
    )
    {
        if ( ! $options)
        {
            return '<strong>$options of '.esc_html($name).' is missing.</strong>';
        }

        $template = $template ?: '<span class="dashi_description">{description}</span>
<select name="{name}" {attr}>
{options}
</select>';

        $is_multilpe = isset($attrs['multiple']);
        if ($is_multilpe)
        {
            $template = str_replace('{name}', '{name}[]', $template);
        }

        $options_html = '';
        foreach ($options as $key => $text)
        {
            if ($is_multilpe)
            {
                $selected = in_array($key, $value) ? ' selected="selected" ' : '';
            }
            else
            {
                $selected = $key == $value ? ' selected="selected" ' : '';
            }
            $options_html .= '<option value="'.esc_html($key).'" '.$selected.'>'.esc_html($text).'</option>';
        }

        return str_replace(
            array(
                '{name}',
                '{options}',
                '{description}',
                '{attr}',
            ),
            array(
                esc_html($name),
                $options_html,
                $description,
                static::array_to_attr($attrs),
            ),
            $template);
    }

    /*
     * radio
     */
    public static function field_radio(
        $name,
        $value = '',
        $options = array(),
        $description = '',
        $attrs = array(),
        $template = ''
    )
    {
        $options_html = '';
        $name_attr = esc_attr($name);
        foreach ($options as $key => $text) {
            $key_attr = esc_attr($key);
            $checked = $key == $value ? ' checked="checked"' : '';
            $options_html .= '<label for="'.$name_attr.'_'.$key_attr.'" class="label_fb">';
            $options_html .= '<input type="radio" name="'.$name_attr.'" value="'.$key_attr.'" id="'.$name_attr.'_'.$key_attr.'"'.$checked.' '.static::array_to_attr($attrs).' />';
            $options_html .= esc_html($text);
            $options_html .= '</label>';
        }

        $template = $template ?: '<span class="dashi_description">{description}</span>
{options}';

        return str_replace(
            array(
                '{name}',
                '{options}',
                '{description}',
                '{attr}',
            ),
            array(
                $name,
                $options_html,
                $description,
                static::array_to_attr($attrs),
            ),
            $template);
    }

    public static function field_checkbox(
        $name,
        $value = array(),
        $options = array(),
        $description = '',
        $attrs = array(),
        $template = ''
    )
    {
        $options_html = '';
        $name_attr = esc_attr($name);

        foreach ($options as $key => $text)
        {
            $key_attr = esc_attr($key);
            $input_id = $name_attr . '_' . $key_attr;
            $checked = is_array($value) && in_array($key, $value) ? ' checked="checked"' : '';

            $options_html .= '<label for="' . $input_id . '" class="label_fb">';
            $options_html .= '<input type="checkbox" name="' . $name_attr . '[]" value="' . $key_attr . '" id="' . $input_id . '"' . $checked . ' ' . static::array_to_attr($attrs) . ' />';
            $options_html .= esc_html($text);
            $options_html .= '</label>';
        }

        $template = $template ?: '<span class="dashi_description">{description}</span>
    {options}';

        return str_replace(
            array(
                '{name}',
                '{options}',
                '{description}',
                '{attr}',
            ),
            array(
                $name_attr,
                $options_html,
                $description,
                static::array_to_attr($attrs),
            ),
            $template
        );
    }

    public static function field_file(
        $name,
        $value,
        $description,
        $attrs,
        $template,
        $is_use_wp_uploader
    )
    {
        $html = '';
        $name_attr = esc_attr($name);
        $value_attr = esc_attr($value);
        $id_attr = isset($attrs['id']) ? esc_attr($attrs['id']) : '';

        if ($is_use_wp_uploader)
        {
            $html .= $description ? '<span class="dashi_description">' . esc_html($description) . '</span>' : '';

            $html .= '<input style="width:72%;" type="text" name="' . $name_attr . '" id="upload_field_' . $id_attr . '" value="' . $value_attr . '" />';
            $html .= '<input style="width:25%;float:right;" class="button upload_file_button" type="button" value="' . esc_attr(__('upload', 'dashi')) . '" />';

            if ($value && preg_match('/\.(jpg|jpeg|png|gif)$/i', $value))
            {
                $html .= '<div class="dashi_uploaded_thumbnail">';
                $html .= '<a href="' . esc_url($value) . '" target="_blank">';
                $html .= '<img src="' . esc_url($value) . '" alt="image" width="80" />';
                $html .= '</a></div>';
            }
        }
        else
        {
            // 通常の file input（value は空）
            $html .= static::input_base(
                'file',
                $name,
                '', // value は空でよい
                esc_html($description),
                $attrs,
                $template
            );
        }

        return $html;
    }

    /*
     * array を html の attribute に
     */
    public static function array_to_attr($attrs) {
        $attr_strs = '';

        foreach ((array) $attrs as $property => $value) {
            // Ignore null/false
            if ($value === null or $value === false) {
                continue;
            }

            // validation test
            if ($property == 'required') continue;

            // If the key is numeric then it must be something like selected="selected"
            if (is_numeric($property))
            {
                $property = $value;
            }

            $attr_strs .= esc_html($property).'="'.esc_html($value).'" ';
        }

        // strip off the last space for return
        return trim($attr_strs);
    }
}
