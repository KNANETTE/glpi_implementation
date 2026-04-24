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

/* components/form/snmpcredential.html.twig */
class __TwigTemplate_9eee3d8333ea82b64fd4842685bf175e extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'more_fields' => [$this, 'block_more_fields'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 33
        return "generic_show_form.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 34
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "components/form/snmpcredential.html.twig", 34)->unwrap();
        // line 35
        $context["params"] = (($context["params"]) ?? ([]));
        // line 33
        $this->parent = $this->loadTemplate("generic_show_form.html.twig", "components/form/snmpcredential.html.twig", 33);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 37
    public function block_more_fields($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 38
        yield "   ";
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownArrayField", ["snmpversion", (($__internal_compile_0 = CoreExtension::getAttribute($this->env, $this->source,         // line 40
($context["item"] ?? null), "fields", [], "any", false, false, false, 40)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0["snmpversion"] ?? null) : null), ["-----", "1", "2c", "3"], __("SNMP version"), ["required" => true]], 38, $context, $this->getSourceContext());
        // line 46
        yield "

   ";
        // line 48
        yield CoreExtension::callMacro($macros["fields"], "macro_textField", ["community", (($__internal_compile_1 = CoreExtension::getAttribute($this->env, $this->source,         // line 50
($context["item"] ?? null), "fields", [], "any", false, false, false, 50)) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1["community"] ?? null) : null), __("Community"), ["add_field_attribs" => ["data-snmp-version" => "1"]]], 48, $context, $this->getSourceContext());
        // line 57
        yield "

   ";
        // line 59
        yield CoreExtension::callMacro($macros["fields"], "macro_textField", ["username", (($__internal_compile_2 = CoreExtension::getAttribute($this->env, $this->source,         // line 61
($context["item"] ?? null), "fields", [], "any", false, false, false, 61)) && is_array($__internal_compile_2) || $__internal_compile_2 instanceof ArrayAccess ? ($__internal_compile_2["username"] ?? null) : null), _n("User", "Users", Session::getPluralNumber()), ["add_field_attribs" => ["data-snmp-version" => "3"]]], 59, $context, $this->getSourceContext());
        // line 68
        yield "

   ";
        // line 70
        yield CoreExtension::callMacro($macros["fields"], "macro_nullField", [], 70, $context, $this->getSourceContext());
        yield "

   ";
        // line 72
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownArrayField", ["authentication", (($__internal_compile_3 = CoreExtension::getAttribute($this->env, $this->source,         // line 74
($context["item"] ?? null), "fields", [], "any", false, false, false, 74)) && is_array($__internal_compile_3) || $__internal_compile_3 instanceof ArrayAccess ? ($__internal_compile_3["authentication"] ?? null) : null), ["-----", "MD5", "SHA", "SHA224", "SHA256", "SHA384", "SHA512"], __("Encryption protocol for authentication "), ["add_field_attribs" => ["data-snmp-version" => "3"]]], 72, $context, $this->getSourceContext());
        // line 82
        yield "

   ";
        // line 84
        yield CoreExtension::callMacro($macros["fields"], "macro_nullField", [], 84, $context, $this->getSourceContext());
        yield "

   ";
        // line 86
        yield CoreExtension::callMacro($macros["fields"], "macro_passwordField", ["auth_passphrase", (($__internal_compile_4 = CoreExtension::getAttribute($this->env, $this->source,         // line 88
($context["item"] ?? null), "fields", [], "any", false, false, false, 88)) && is_array($__internal_compile_4) || $__internal_compile_4 instanceof ArrayAccess ? ($__internal_compile_4["auth_passphrase"] ?? null) : null), __("Password"), ["add_field_attribs" => ["data-snmp-version" => "3"]]], 86, $context, $this->getSourceContext());
        // line 95
        yield "

   ";
        // line 97
        yield CoreExtension::callMacro($macros["fields"], "macro_nullField", [], 97, $context, $this->getSourceContext());
        yield "

   ";
        // line 99
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownArrayField", ["encryption", (($__internal_compile_5 = CoreExtension::getAttribute($this->env, $this->source,         // line 101
($context["item"] ?? null), "fields", [], "any", false, false, false, 101)) && is_array($__internal_compile_5) || $__internal_compile_5 instanceof ArrayAccess ? ($__internal_compile_5["encryption"] ?? null) : null), ["-----", "DES", "AES128", "Triple-DES", "Cisco AES192", "Cisco AES256", "AES192 (IETF draft)", "AES256 (IETF draft)"], __("Encryption protocol for data"), ["add_field_attribs" => ["data-snmp-version" => "3"]]], 99, $context, $this->getSourceContext());
        // line 109
        yield "

   ";
        // line 111
        yield CoreExtension::callMacro($macros["fields"], "macro_nullField", [], 111, $context, $this->getSourceContext());
        yield "

   ";
        // line 113
        yield CoreExtension::callMacro($macros["fields"], "macro_passwordField", ["priv_passphrase", (($__internal_compile_6 = CoreExtension::getAttribute($this->env, $this->source,         // line 115
($context["item"] ?? null), "fields", [], "any", false, false, false, 115)) && is_array($__internal_compile_6) || $__internal_compile_6 instanceof ArrayAccess ? ($__internal_compile_6["priv_passphrase"] ?? null) : null), __("Password"), ["add_field_attribs" => ["data-snmp-version" => "3"]]], 113, $context, $this->getSourceContext());
        // line 122
        yield "

   <script>

      const filterFormForSNMPVersion = (version) => {
         // Hide all elements with data-snmp-version attribute by default
         \$('.form-field[data-snmp-version]').hide();
         if (version === '1' || version === '2') {
            \$('.form-field[data-snmp-version=\"1\"]').show();
         } else if (version === '3') {
            \$('.form-field[data-snmp-version=\"3\"]').show();
         }
      }
      filterFormForSNMPVersion(\$('select[name=\"snmpversion\"]').val());
      // If there is already a snmpversion selected, show the corresponding elements
      \$('select[name=\"snmpversion\"]').on('change', (e) => {
         const selection = \$(e.currentTarget).val();
         filterFormForSNMPVersion(selection);
      });
   </script>
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "components/form/snmpcredential.html.twig";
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
        return array (  122 => 122,  120 => 115,  119 => 113,  114 => 111,  110 => 109,  108 => 101,  107 => 99,  102 => 97,  98 => 95,  96 => 88,  95 => 86,  90 => 84,  86 => 82,  84 => 74,  83 => 72,  78 => 70,  74 => 68,  72 => 61,  71 => 59,  67 => 57,  65 => 50,  64 => 48,  60 => 46,  58 => 40,  56 => 38,  52 => 37,  47 => 33,  45 => 35,  43 => 34,  36 => 33,);
    }

    public function getSourceContext()
    {
        return new Source("", "components/form/snmpcredential.html.twig", "C:\\inetpub\\wwwroot\\glpi\\templates\\components\\form\\snmpcredential.html.twig");
    }
}
