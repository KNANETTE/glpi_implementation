<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* pages/setup/general/general_setup.html.twig */
class __TwigTemplate_65b5369a65705dddefabdbd4e23399b2 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'config_fields' => [$this, 'block_config_fields'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 33
        return "pages/setup/general/base_form.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 34
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "pages/setup/general/general_setup.html.twig", 34)->unwrap();
        // line 38
        $context["field_options"] = ["field_class" => "col-12 col-xxl-6 col-sm-6", "label_class" => "col-xxl-8", "input_class" => "col-xxl-4"];
        // line 44
        $context["field_options"] = ["field_class" => "col-12 col-xxl-6 col-sm-6", "full_width" => true];
        // line 49
        $context["inline_field_options"] = Twig\Extension\CoreExtension::merge(($context["field_options"] ?? null), ["input_addclass" => "w-auto"]);
        // line 33
        $this->parent = $this->loadTemplate("pages/setup/general/base_form.html.twig", "pages/setup/general/general_setup.html.twig", 33);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 53
    public function block_config_fields($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 54
        yield "
<div class=\"row ps-4\">

    ";
        // line 57
        yield CoreExtension::callMacro($macros["fields"], "macro_textField", ["url_base", (($__internal_compile_0 =         // line 59
($context["config"] ?? null)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0["url_base"] ?? null) : null), __("URL of the application"),         // line 61
($context["field_options"] ?? null)], 57, $context, $this->getSourceContext());
        // line 62
        yield "

    ";
        // line 64
        yield CoreExtension::callMacro($macros["fields"], "macro_textareaField", ["text_login", (($__internal_compile_1 =         // line 66
($context["config"] ?? null)) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1["text_login"] ?? null) : null), __("Text in the login box"), Twig\Extension\CoreExtension::merge(        // line 68
($context["field_options"] ?? null), ["enable_richtext" => true, "enable_images" => false])], 64, $context, $this->getSourceContext());
        // line 72
        yield "

    ";
        // line 74
        yield CoreExtension::callMacro($macros["fields"], "macro_textField", ["helpdesk_doc_url", (($__internal_compile_2 =         // line 76
($context["config"] ?? null)) && is_array($__internal_compile_2) || $__internal_compile_2 instanceof ArrayAccess ? ($__internal_compile_2["helpdesk_doc_url"] ?? null) : null), __("Simplified interface help link"),         // line 78
($context["field_options"] ?? null)], 74, $context, $this->getSourceContext());
        // line 79
        yield "

    ";
        // line 81
        yield CoreExtension::callMacro($macros["fields"], "macro_textField", ["central_doc_url", (($__internal_compile_3 =         // line 83
($context["config"] ?? null)) && is_array($__internal_compile_3) || $__internal_compile_3 instanceof ArrayAccess ? ($__internal_compile_3["central_doc_url"] ?? null) : null), __("Standard interface help link"),         // line 85
($context["field_options"] ?? null)], 81, $context, $this->getSourceContext());
        // line 86
        yield "

    ";
        // line 88
        yield CoreExtension::callMacro($macros["fields"], "macro_numberField", ["decimal_number", (($__internal_compile_4 =         // line 90
($context["config"] ?? null)) && is_array($__internal_compile_4) || $__internal_compile_4 instanceof ArrayAccess ? ($__internal_compile_4["decimal_number"] ?? null) : null), __("Default decimals limit"), Twig\Extension\CoreExtension::merge(        // line 92
($context["inline_field_options"] ?? null), ["min" => 1, "max" => 4, "required" => true])], 88, $context, $this->getSourceContext());
        // line 97
        yield "

    ";
        // line 99
        yield CoreExtension::callMacro($macros["fields"], "macro_checkboxField", ["use_public_faq", (($__internal_compile_5 =         // line 101
($context["config"] ?? null)) && is_array($__internal_compile_5) || $__internal_compile_5 instanceof ArrayAccess ? ($__internal_compile_5["use_public_faq"] ?? null) : null), __("Allow FAQ anonymous access"),         // line 103
($context["field_options"] ?? null)], 99, $context, $this->getSourceContext());
        // line 104
        yield "

</div>

<div class=\"hr-text\">
    <i class=\"ti ti-language\"></i>
    <span>";
        // line 110
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Translations"), "html", null, true);
        yield "</span>
</div>

<div class=\"row ps-4\">

    ";
        // line 115
        yield CoreExtension::callMacro($macros["fields"], "macro_checkboxField", ["translate_dropdowns", (($__internal_compile_6 =         // line 117
($context["config"] ?? null)) && is_array($__internal_compile_6) || $__internal_compile_6 instanceof ArrayAccess ? ($__internal_compile_6["translate_dropdowns"] ?? null) : null), __("Translation of dropdowns"),         // line 119
($context["field_options"] ?? null)], 115, $context, $this->getSourceContext());
        // line 120
        yield "

    ";
        // line 122
        yield CoreExtension::callMacro($macros["fields"], "macro_checkboxField", ["translate_kb", (($__internal_compile_7 =         // line 124
($context["config"] ?? null)) && is_array($__internal_compile_7) || $__internal_compile_7 instanceof ArrayAccess ? ($__internal_compile_7["translate_kb"] ?? null) : null), __("Knowledge base translation"),         // line 126
($context["field_options"] ?? null)], 122, $context, $this->getSourceContext());
        // line 127
        yield "

    ";
        // line 129
        yield CoreExtension::callMacro($macros["fields"], "macro_checkboxField", ["translate_reminders", (($__internal_compile_8 =         // line 131
($context["config"] ?? null)) && is_array($__internal_compile_8) || $__internal_compile_8 instanceof ArrayAccess ? ($__internal_compile_8["translate_reminders"] ?? null) : null), __("Translation of reminders"),         // line 133
($context["field_options"] ?? null)], 129, $context, $this->getSourceContext());
        // line 134
        yield "

</div>

<div class=\"hr-text\">
    <i class=\"ti ti-list\"></i>
    <span>";
        // line 140
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Dynamic display"), "html", null, true);
        yield "</span>
</div>

<div class=\"row ps-4\">

    ";
        // line 145
        yield CoreExtension::callMacro($macros["fields"], "macro_numberField", ["dropdown_max", (($__internal_compile_9 =         // line 147
($context["config"] ?? null)) && is_array($__internal_compile_9) || $__internal_compile_9 instanceof ArrayAccess ? ($__internal_compile_9["dropdown_max"] ?? null) : null), __("Page size for dropdown (paging using scroll)"), Twig\Extension\CoreExtension::merge(        // line 149
($context["inline_field_options"] ?? null), ["min" => 1, "max" => 200, "required" => true])], 145, $context, $this->getSourceContext());
        // line 154
        yield "

    ";
        // line 156
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownNumberField", ["ajax_limit_count", (($__internal_compile_10 =         // line 158
($context["config"] ?? null)) && is_array($__internal_compile_10) || $__internal_compile_10 instanceof ArrayAccess ? ($__internal_compile_10["ajax_limit_count"] ?? null) : null), __("Don't show search engine in dropdowns if the number of items is less than"), Twig\Extension\CoreExtension::merge(        // line 160
($context["inline_field_options"] ?? null), ["min" => 1, "max" => 200, "toadd" => ["0" => __("Never")], "width" => "auto", "required" => true])], 156, $context, $this->getSourceContext());
        // line 167
        yield "
</div>

<div class=\"hr-text\">
    <i class=\"ti ti-search\"></i>
    <span>";
        // line 172
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Search engine"), "html", null, true);
        yield "</span>
</div>

<div class=\"row ps-4\">

    ";
        // line 177
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownArrayField", ["allow_search_view", (($__internal_compile_11 =         // line 179
($context["config"] ?? null)) && is_array($__internal_compile_11) || $__internal_compile_11 instanceof ArrayAccess ? ($__internal_compile_11["allow_search_view"] ?? null) : null), [__("No"), Twig\Extension\CoreExtension::sprintf(__("%1\$s (%2\$s)"), __("Yes"), __("last criterion")), Twig\Extension\CoreExtension::sprintf(__("%1\$s (%2\$s)"), __("Yes"), __("default criterion"))], __("Items seen"), Twig\Extension\CoreExtension::merge(        // line 186
($context["inline_field_options"] ?? null), ["width" => "auto"])], 177, $context, $this->getSourceContext());
        // line 189
        yield "

    ";
        // line 191
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["allow_search_global", (($__internal_compile_12 =         // line 193
($context["config"] ?? null)) && is_array($__internal_compile_12) || $__internal_compile_12 instanceof ArrayAccess ? ($__internal_compile_12["allow_search_global"] ?? null) : null), __("Global search"), Twig\Extension\CoreExtension::merge(        // line 195
($context["inline_field_options"] ?? null), ["width" => "auto"])], 191, $context, $this->getSourceContext());
        // line 198
        yield "

    ";
        // line 200
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownArrayField", ["allow_search_all", (($__internal_compile_13 =         // line 202
($context["config"] ?? null)) && is_array($__internal_compile_13) || $__internal_compile_13 instanceof ArrayAccess ? ($__internal_compile_13["allow_search_all"] ?? null) : null), [__("No"), Twig\Extension\CoreExtension::sprintf(__("%1\$s (%2\$s)"), __("Yes"), __("last criterion"))], __("All"), Twig\Extension\CoreExtension::merge(        // line 208
($context["inline_field_options"] ?? null), ["width" => "auto"])], 200, $context, $this->getSourceContext());
        // line 211
        yield "

    ";
        // line 213
        yield CoreExtension::callMacro($macros["fields"], "macro_numberField", ["list_limit_max", (($__internal_compile_14 =         // line 215
($context["config"] ?? null)) && is_array($__internal_compile_14) || $__internal_compile_14 instanceof ArrayAccess ? ($__internal_compile_14["list_limit_max"] ?? null) : null), __("Default search results limit (page)"), Twig\Extension\CoreExtension::merge(        // line 217
($context["inline_field_options"] ?? null), ["min" => 5, "max" => 200, "step" => 5, "required" => true])], 213, $context, $this->getSourceContext());
        // line 223
        yield "

    ";
        // line 225
        yield CoreExtension::callMacro($macros["fields"], "macro_numberField", ["cut", (($__internal_compile_15 =         // line 227
($context["config"] ?? null)) && is_array($__internal_compile_15) || $__internal_compile_15 instanceof ArrayAccess ? ($__internal_compile_15["cut"] ?? null) : null), __("Default characters limit (summary text boxes)"), Twig\Extension\CoreExtension::merge(        // line 229
($context["inline_field_options"] ?? null), ["step" => 50, "required" => true])], 225, $context, $this->getSourceContext());
        // line 233
        yield "

    ";
        // line 235
        yield CoreExtension::callMacro($macros["fields"], "macro_numberField", ["url_maxlength", (($__internal_compile_16 =         // line 237
($context["config"] ?? null)) && is_array($__internal_compile_16) || $__internal_compile_16 instanceof ArrayAccess ? ($__internal_compile_16["url_maxlength"] ?? null) : null), __("Default url length limit"), Twig\Extension\CoreExtension::merge(        // line 239
($context["inline_field_options"] ?? null), ["min" => 20, "max" => 80, "step" => 5, "required" => true])], 235, $context, $this->getSourceContext());
        // line 245
        yield "

</div>

<div class=\"hr-text\">
    <i class=\"ti ti-lock\"></i>
    <span>";
        // line 251
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Item locks"), "html", null, true);
        yield "</span>
</div>

<div class=\"row ps-4\">

    ";
        // line 256
        $context["locks_rand"] = Twig\Extension\CoreExtension::random($this->env->getCharset());
        // line 257
        yield "    ";
        $context["id_lock_use_lock_item"] = ("lock_use_lock_item_" . ($context["locks_rand"] ?? null));
        // line 258
        yield "    ";
        $context["id_lock_lockprofile_id"] = ("dropdown_lock_lockprofile_id" . ($context["locks_rand"] ?? null));
        // line 259
        yield "    ";
        $context["id_lock_item_list_id"] = ("dropdown_lock_item_list" . ($context["locks_rand"] ?? null));
        // line 260
        yield "    ";
        yield CoreExtension::callMacro($macros["fields"], "macro_checkboxField", ["lock_use_lock_item", (($__internal_compile_17 =         // line 262
($context["config"] ?? null)) && is_array($__internal_compile_17) || $__internal_compile_17 instanceof ArrayAccess ? ($__internal_compile_17["lock_use_lock_item"] ?? null) : null), __("Use locks"), Twig\Extension\CoreExtension::merge(        // line 264
($context["field_options"] ?? null), ["id" =>         // line 265
($context["id_lock_use_lock_item"] ?? null)])], 260, $context, $this->getSourceContext());
        // line 267
        yield "

    ";
        // line 269
        $context["lock_options"] = ($context["field_options"] ?? null);
        // line 270
        yield "    ";
        if ( !(($__internal_compile_18 = ($context["config"] ?? null)) && is_array($__internal_compile_18) || $__internal_compile_18 instanceof ArrayAccess ? ($__internal_compile_18["lock_use_lock_item"] ?? null) : null)) {
            // line 271
            yield "        ";
            $context["lock_options"] = Twig\Extension\CoreExtension::merge(($context["lock_options"] ?? null), ["disabled" => true]);
            // line 274
            yield "    ";
        }
        // line 275
        yield "
    ";
        // line 276
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownField", ["Profile", "lock_lockprofile_id", (($__internal_compile_19 =         // line 279
($context["config"] ?? null)) && is_array($__internal_compile_19) || $__internal_compile_19 instanceof ArrayAccess ? ($__internal_compile_19["lock_lockprofile_id"] ?? null) : null), __("Profile to be used when locking items"), Twig\Extension\CoreExtension::merge(Twig\Extension\CoreExtension::merge(        // line 281
($context["inline_field_options"] ?? null), ($context["lock_options"] ?? null)), ["width" => "auto", "rand" =>         // line 283
($context["locks_rand"] ?? null), "condition" => ["interface" => "central"]])], 276, $context, $this->getSourceContext());
        // line 288
        yield "

    ";
        // line 290
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownArrayField", ["lock_item_list", "", $this->extensions['Glpi\Application\View\Extension\PhpExtension']->call("ObjectLock::getLockableObjects"), __("List of items to lock"), Twig\Extension\CoreExtension::merge(        // line 295
($context["lock_options"] ?? null), ["multiple" => true, "values" => (($__internal_compile_20 =         // line 297
($context["config"] ?? null)) && is_array($__internal_compile_20) || $__internal_compile_20 instanceof ArrayAccess ? ($__internal_compile_20["lock_item_list"] ?? null) : null), "rand" =>         // line 298
($context["locks_rand"] ?? null)])], 290, $context, $this->getSourceContext());
        // line 300
        yield "

    <script>
    \$(function(ready){
        \$('#";
        // line 304
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["id_lock_use_lock_item"] ?? null), "html", null, true);
        yield "').change(function(){
            var enabled = this.checked;
            \$('#";
        // line 306
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["id_lock_lockprofile_id"] ?? null), "html", null, true);
        yield "').prop('disabled', !enabled);
            \$('#";
        // line 307
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["id_lock_item_list_id"] ?? null), "html", null, true);
        yield "').prop('disabled', !enabled);
        });
    });
    </script>
</div>

<div class=\"hr-text\">
    <i class=\"ti ti-login\"></i>
    <span>";
        // line 315
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Auto Login"), "html", null, true);
        yield "</span>
</div>

<div class=\"row ps-4\">

    ";
        // line 320
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownTimestampField", ["login_remember_time", (($__internal_compile_21 =         // line 322
($context["config"] ?? null)) && is_array($__internal_compile_21) || $__internal_compile_21 instanceof ArrayAccess ? ($__internal_compile_21["login_remember_time"] ?? null) : null), __("Time to allow \"Remember Me\""), Twig\Extension\CoreExtension::merge(        // line 324
($context["inline_field_options"] ?? null), ["emptylabel" => __("Disabled"), "min" => 0, "max" => (Twig\Extension\CoreExtension::constant("MONTH_TIMESTAMP") * 2), "step" => Twig\Extension\CoreExtension::constant("DAY_TIMESTAMP"), "toadd" => [Twig\Extension\CoreExtension::constant("HOUR_TIMESTAMP"), (Twig\Extension\CoreExtension::constant("HOUR_TIMESTAMP") * 2), (Twig\Extension\CoreExtension::constant("HOUR_TIMESTAMP") * 6), (Twig\Extension\CoreExtension::constant("HOUR_TIMESTAMP") * 12)], "width" => "auto"])], 320, $context, $this->getSourceContext());
        // line 337
        yield "

    ";
        // line 339
        yield CoreExtension::callMacro($macros["fields"], "macro_checkboxField", ["login_remember_default", (($__internal_compile_22 =         // line 341
($context["config"] ?? null)) && is_array($__internal_compile_22) || $__internal_compile_22 instanceof ArrayAccess ? ($__internal_compile_22["login_remember_default"] ?? null) : null), __("Default state of checkbox"),         // line 343
($context["field_options"] ?? null)], 339, $context, $this->getSourceContext());
        // line 344
        yield "

    ";
        // line 346
        yield CoreExtension::callMacro($macros["fields"], "macro_checkboxField", ["display_login_source", (($__internal_compile_23 =         // line 348
($context["config"] ?? null)) && is_array($__internal_compile_23) || $__internal_compile_23 instanceof ArrayAccess ? ($__internal_compile_23["display_login_source"] ?? null) : null), __("Display source dropdown on login page"),         // line 350
($context["field_options"] ?? null)], 346, $context, $this->getSourceContext());
        // line 351
        yield "
</div>

";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "pages/setup/general/general_setup.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  351 => 351,  349 => 350,  348 => 348,  347 => 346,  343 => 344,  341 => 343,  340 => 341,  339 => 339,  335 => 337,  333 => 324,  332 => 322,  331 => 320,  323 => 315,  312 => 307,  308 => 306,  303 => 304,  297 => 300,  295 => 298,  294 => 297,  293 => 295,  292 => 290,  288 => 288,  286 => 283,  285 => 281,  284 => 279,  283 => 276,  280 => 275,  277 => 274,  274 => 271,  271 => 270,  269 => 269,  265 => 267,  263 => 265,  262 => 264,  261 => 262,  259 => 260,  256 => 259,  253 => 258,  250 => 257,  248 => 256,  240 => 251,  232 => 245,  230 => 239,  229 => 237,  228 => 235,  224 => 233,  222 => 229,  221 => 227,  220 => 225,  216 => 223,  214 => 217,  213 => 215,  212 => 213,  208 => 211,  206 => 208,  205 => 202,  204 => 200,  200 => 198,  198 => 195,  197 => 193,  196 => 191,  192 => 189,  190 => 186,  189 => 179,  188 => 177,  180 => 172,  173 => 167,  171 => 160,  170 => 158,  169 => 156,  165 => 154,  163 => 149,  162 => 147,  161 => 145,  153 => 140,  145 => 134,  143 => 133,  142 => 131,  141 => 129,  137 => 127,  135 => 126,  134 => 124,  133 => 122,  129 => 120,  127 => 119,  126 => 117,  125 => 115,  117 => 110,  109 => 104,  107 => 103,  106 => 101,  105 => 99,  101 => 97,  99 => 92,  98 => 90,  97 => 88,  93 => 86,  91 => 85,  90 => 83,  89 => 81,  85 => 79,  83 => 78,  82 => 76,  81 => 74,  77 => 72,  75 => 68,  74 => 66,  73 => 64,  69 => 62,  67 => 61,  66 => 59,  65 => 57,  60 => 54,  56 => 53,  51 => 33,  49 => 49,  47 => 44,  45 => 38,  43 => 34,  36 => 33,);
    }

    public function getSourceContext()
    {
        return new Source("", "pages/setup/general/general_setup.html.twig", "C:\\inetpub\\wwwroot\\glpi\\templates\\pages\\setup\\general\\general_setup.html.twig");
    }
}
