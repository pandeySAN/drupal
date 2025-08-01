<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* themes/custom/IITB_Theme-main/templates/page.html.twig */
class __TwigTemplate_819ffa4c6d7713dc31442806720af2a3 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
        $this->sandbox = $this->env->getExtension('\Twig\Extension\SandboxExtension');
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("iitb_theme/global-styling"), "html", null, true);
        echo "

<div id=\"page-wrapper\">

  ";
        // line 5
        if ((array_key_exists("top_logo_urls", $context) && (twig_length_filter($this->env, ($context["top_logo_urls"] ?? null)) > 0))) {
            // line 6
            echo "    <div id=\"top-logos\" class=\"region-top-logos\">
      ";
            // line 7
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["top_logo_urls"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["logo_url"]) {
                // line 8
                echo "        <img src=\"";
                echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed($context["logo_url"], 8, $this->source), "html", null, true);
                echo "\" alt=\"Top Logo\" class=\"top-logo-img\" />
      ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['logo_url'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 10
            echo "    </div>
  ";
        }
        // line 12
        echo "
  <header id=\"logo-header\" class=\"site-header\">
    ";
        // line 14
        if (twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "header", [], "any", false, false, true, 14)) {
            // line 15
            echo "      <nav class=\"menu-bar\" style=\"background-color: ";
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["navbar_background"] ?? null), 15, $this->source), "html", null, true);
            echo ";\">
        ";
            // line 16
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "header", [], "any", false, false, true, 16), 16, $this->source), "html", null, true);
            echo "
      </nav>
    ";
        }
        // line 19
        echo "  </header>

  <div class=\"hero-overlay\">
    <div class=\"overlay-container\">
      ";
        // line 23
        if (($context["hero_url"] ?? null)) {
            // line 24
            echo "        <img src=\"";
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["hero_url"] ?? null), 24, $this->source), "html", null, true);
            echo "\" alt=\"Map background\" class=\"bg-image\" />
      ";
        }
        // line 26
        echo "
      ";
        // line 27
        if (($context["hero_overlay_url"] ?? null)) {
            // line 28
            echo "        <img src=\"";
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["hero_overlay_url"] ?? null), 28, $this->source), "html", null, true);
            echo "\" alt=\"Overlay Logo\" class=\"overlay-image\" />
      ";
        }
        // line 30
        echo "
      ";
        // line 31
        if (($context["clickhere_button_url"] ?? null)) {
            // line 32
            echo "        <a href=\"#timeline\">
          <img src=\"";
            // line 33
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["clickhere_button_url"] ?? null), 33, $this->source), "html", null, true);
            echo "\" alt=\"Click here\" class=\"overlay-clickhere-image\" />
        </a>
      ";
        }
        // line 36
        echo "
      ";
        // line 37
        if (($context["register_button_url"] ?? null)) {
            // line 38
            echo "        <a href=\"#register\">
          <img src=\"";
            // line 39
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["register_button_url"] ?? null), 39, $this->source), "html", null, true);
            echo "\" alt=\"Register\" class=\"overlay-regi-image\" />
        </a>
      ";
        }
        // line 42
        echo "
      ";
        // line 43
        if (($context["bubble_gif_url"] ?? null)) {
            // line 44
            echo "        <a href=\"#!\" class=\"open-popup\" data-popup=\"popupModal\">
          <img src=\"";
            // line 45
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["bubble_gif_url"] ?? null), 45, $this->source), "html", null, true);
            echo "\" alt=\"Stats Bubble\" class=\"bubble-gif\" />
        </a>

        <div id=\"popupModal\" class=\"popup-modal\">
          <div class=\"popup-content\">
            <span class=\"close-btn\">&times;</span>
            <img src=\"";
            // line 51
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["map_image_url"] ?? null), 51, $this->source), "html", null, true);
            echo "\" alt=\"Map Image\" class=\"popup-map-image\" />
          </div>
        </div>
      ";
        }
        // line 55
        echo "    </div>
  </div>

  <main role=\"main\"
  ";
        // line 59
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 59), 59, $this->source), "html", null, true);
        echo "
    ";
        // line 60
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 60), "iitb_theme_aboutsection", [], "any", false, false, true, 60)) {
            // line 61
            echo "      <section id=\"about\">
        ";
            // line 62
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 62), "iitb_theme_aboutsection", [], "any", false, false, true, 62), 62, $this->source), "html", null, true);
            echo "
      </section>
    ";
        }
        // line 65
        echo "
    ";
        // line 66
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 66), "iitb_theme_mapathonregister", [], "any", false, false, true, 66)) {
            // line 67
            echo "      <section id=\"register\">
        ";
            // line 68
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 68), "iitb_theme_mapathonregister", [], "any", false, false, true, 68), 68, $this->source), "html", null, true);
            echo "
      </section>
    ";
        }
        // line 71
        echo "
    ";
        // line 72
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 72), "iitb_theme_importantdates", [], "any", false, false, true, 72)) {
            // line 73
            echo "      <section id=\"important-dates\">
        ";
            // line 74
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 74), "iitb_theme_importantdates", [], "any", false, false, true, 74), 74, $this->source), "html", null, true);
            echo "
      </section>
    ";
        }
        // line 77
        echo "
    ";
        // line 78
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 78), "iitb_theme_fosseegismandates", [], "any", false, false, true, 78)) {
            // line 79
            echo "      <section id=\"gis-mandates\">
        ";
            // line 80
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 80), "iitb_theme_fosseegismandates", [], "any", false, false, true, 80), 80, $this->source), "html", null, true);
            echo "
      </section>
    ";
        }
        // line 83
        echo "
    ";
        // line 84
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 84), "iitb_theme_partnernew", [], "any", false, false, true, 84)) {
            // line 85
            echo "      <section id=\"partners\" class=\"partner-section\">
        <h2>Our Partners</h2>
        <div class=\"partner-logos-grid\">
          ";
            // line 88
            if (($context["iitb_logo_url"] ?? null)) {
                // line 89
                echo "            <img src=\"";
                echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["iitb_logo_url"] ?? null), 89, $this->source), "html", null, true);
                echo "\" alt=\"IIT Bombay Logo\" />
          ";
            }
            // line 91
            echo "          ";
            if (($context["fossee_logo_url"] ?? null)) {
                // line 92
                echo "            <img src=\"";
                echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["fossee_logo_url"] ?? null), 92, $this->source), "html", null, true);
                echo "\" alt=\"FOSSEE Logo\" />
          ";
            }
            // line 94
            echo "          ";
            if (($context["spoken_logo_url"] ?? null)) {
                // line 95
                echo "            <img src=\"";
                echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["spoken_logo_url"] ?? null), 95, $this->source), "html", null, true);
                echo "\" alt=\"Spoken Tutorial Logo\" />
          ";
            }
            // line 97
            echo "          ";
            if (($context["rudra_logo_url"] ?? null)) {
                // line 98
                echo "            <img src=\"";
                echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["rudra_logo_url"] ?? null), 98, $this->source), "html", null, true);
                echo "\" alt=\"Rudra Logo\" />
          ";
            }
            // line 100
            echo "          ";
            if (($context["iit_tirupati_logo_url"] ?? null)) {
                // line 101
                echo "            <img src=\"";
                echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["iit_tirupati_logo_url"] ?? null), 101, $this->source), "html", null, true);
                echo "\" alt=\"IIT Tirupati Logo\" />
          ";
            }
            // line 103
            echo "          ";
            if (($context["navavishkaar_logo_url"] ?? null)) {
                // line 104
                echo "            <img src=\"";
                echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["navavishkaar_logo_url"] ?? null), 104, $this->source), "html", null, true);
                echo "\" alt=\"Navavishkaar Logo\" />
          ";
            }
            // line 106
            echo "        </div>

        ";
            // line 108
            if ((($context["tn_logo_url"] ?? null) || ($context["nm_icps_logo_url"] ?? null))) {
                // line 109
                echo "          <h2>Knowledge Partners</h2>
          <div class=\"knowledge-partner-logos-grid\">
            ";
                // line 111
                if (($context["tn_logo_url"] ?? null)) {
                    // line 112
                    echo "              <img src=\"";
                    echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["tn_logo_url"] ?? null), 112, $this->source), "html", null, true);
                    echo "\" alt=\"TN Logo\" />
            ";
                }
                // line 114
                echo "            ";
                if (($context["nm_icps_logo_url"] ?? null)) {
                    // line 115
                    echo "              <img src=\"";
                    echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["nm_icps_logo_url"] ?? null), 115, $this->source), "html", null, true);
                    echo "\" alt=\"NM-ICPS Logo\" />
            ";
                }
                // line 117
                echo "          </div>
        ";
            }
            // line 119
            echo "      </section>
    ";
        }
        // line 121
        echo "
    ";
        // line 122
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 122), "iitb_theme_mapathontheme_5", [], "any", false, false, true, 122)) {
            // line 123
            echo "      <section id=\"mapathon-themes\">
        ";
            // line 124
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 124), "iitb_theme_mapathontheme_5", [], "any", false, false, true, 124), 124, $this->source), "html", null, true);
            echo "
      </section>
    ";
        }
        // line 127
        echo "
    ";
        // line 128
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 128), "iitb_theme_mapathonprocessflow", [], "any", false, false, true, 128)) {
            // line 129
            echo "      <section id=\"mapathon-process-flow\">
        ";
            // line 130
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 130), "iitb_theme_mapathonprocessflow", [], "any", false, false, true, 130), 130, $this->source), "html", null, true);
            echo "
      </section>
    ";
        }
        // line 133
        echo "
    ";
        // line 134
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 134), "iitb_theme_eligibility", [], "any", false, false, true, 134)) {
            // line 135
            echo "      <section id=\"eligibility\">
        ";
            // line 136
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 136), "iitb_theme_eligibility", [], "any", false, false, true, 136), 136, $this->source), "html", null, true);
            echo "
      </section>
    ";
        }
        // line 139
        echo "
    ";
        // line 140
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 140), "iitb_theme_organisingteam", [], "any", false, false, true, 140)) {
            // line 141
            echo "      <section id=\"organising-team\">
        ";
            // line 142
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 142), "iitb_theme_organisingteam", [], "any", false, false, true, 142), 142, $this->source), "html", null, true);
            echo "
      </section>
    ";
        }
        // line 145
        echo "
    ";
        // line 146
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 146), "iitb_theme_contactus", [], "any", false, false, true, 146)) {
            // line 147
            echo "      <section id=\"contact\">
        ";
            // line 148
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 148), "iitb_theme_contactus", [], "any", false, false, true, 148), 148, $this->source), "html", null, true);
            echo "
      </section>
    ";
        }
        // line 151
        echo "
  </main>

  <div class=\"social-sidebar\">
    ";
        // line 155
        if (($context["facebook_icon_url"] ?? null)) {
            // line 156
            echo "      <a href=\"https://www.facebook.com/FOSSEENMEICT/\" target=\"_blank\">
        <img src=\"";
            // line 157
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["facebook_icon_url"] ?? null), 157, $this->source), "html", null, true);
            echo "\" alt=\"Facebook\" />
      </a>
    ";
        }
        // line 160
        echo "    ";
        if (($context["instagram_icon_url"] ?? null)) {
            // line 161
            echo "      <a href=\"https://www.instagram.com/fossee_nmeict/\" target=\"_blank\">
        <img src=\"";
            // line 162
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["instagram_icon_url"] ?? null), 162, $this->source), "html", null, true);
            echo "\" alt=\"Instagram\" />
      </a>
    ";
        }
        // line 165
        echo "    ";
        if (($context["twitter_icon_url"] ?? null)) {
            // line 166
            echo "      <a href=\"https://twitter.com/FOSSEE/\" target=\"_blank\">
        <img src=\"";
            // line 167
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["twitter_icon_url"] ?? null), 167, $this->source), "html", null, true);
            echo "\" alt=\"Twitter\" />
      </a>
    ";
        }
        // line 170
        echo "    ";
        if (($context["linkedin_icon_url"] ?? null)) {
            // line 171
            echo "      <a href=\"https://www.linkedin.com/company/fossee-iitb/\" target=\"_blank\">
        <img src=\"";
            // line 172
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["linkedin_icon_url"] ?? null), 172, $this->source), "html", null, true);
            echo "\" alt=\"LinkedIn\" />
      </a>
    ";
        }
        // line 175
        echo "  </div>

  ";
        // line 177
        if (twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 177)) {
            // line 178
            echo "    <footer class=\"mapathon-footer\" id=\"custom-footer\" style=\"background-color: ";
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["footer_background"] ?? null), 178, $this->source), "html", null, true);
            echo ";\">
      ";
            // line 179
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 179), 179, $this->source), "html", null, true);
            echo "
    </footer>
  ";
        }
        // line 182
        echo "
  ";
        // line 183
        if (twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "navigation", [], "any", false, false, true, 183)) {
            // line 184
            echo "    <div class=\"navigation region\">
      ";
            // line 185
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["page"] ?? null), "navigation", [], "any", false, false, true, 185), 185, $this->source), "html", null, true);
            echo "
    </div>
  ";
        }
        // line 188
        echo "
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["top_logo_urls", "page", "navbar_background", "hero_url", "hero_overlay_url", "clickhere_button_url", "register_button_url", "bubble_gif_url", "map_image_url", "iitb_logo_url", "fossee_logo_url", "spoken_logo_url", "rudra_logo_url", "iit_tirupati_logo_url", "navavishkaar_logo_url", "tn_logo_url", "nm_icps_logo_url", "facebook_icon_url", "instagram_icon_url", "twitter_icon_url", "linkedin_icon_url", "footer_background"]);    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/custom/IITB_Theme-main/templates/page.html.twig";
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
        return array (  477 => 188,  471 => 185,  468 => 184,  466 => 183,  463 => 182,  457 => 179,  452 => 178,  450 => 177,  446 => 175,  440 => 172,  437 => 171,  434 => 170,  428 => 167,  425 => 166,  422 => 165,  416 => 162,  413 => 161,  410 => 160,  404 => 157,  401 => 156,  399 => 155,  393 => 151,  387 => 148,  384 => 147,  382 => 146,  379 => 145,  373 => 142,  370 => 141,  368 => 140,  365 => 139,  359 => 136,  356 => 135,  354 => 134,  351 => 133,  345 => 130,  342 => 129,  340 => 128,  337 => 127,  331 => 124,  328 => 123,  326 => 122,  323 => 121,  319 => 119,  315 => 117,  309 => 115,  306 => 114,  300 => 112,  298 => 111,  294 => 109,  292 => 108,  288 => 106,  282 => 104,  279 => 103,  273 => 101,  270 => 100,  264 => 98,  261 => 97,  255 => 95,  252 => 94,  246 => 92,  243 => 91,  237 => 89,  235 => 88,  230 => 85,  228 => 84,  225 => 83,  219 => 80,  216 => 79,  214 => 78,  211 => 77,  205 => 74,  202 => 73,  200 => 72,  197 => 71,  191 => 68,  188 => 67,  186 => 66,  183 => 65,  177 => 62,  174 => 61,  172 => 60,  168 => 59,  162 => 55,  155 => 51,  146 => 45,  143 => 44,  141 => 43,  138 => 42,  132 => 39,  129 => 38,  127 => 37,  124 => 36,  118 => 33,  115 => 32,  113 => 31,  110 => 30,  104 => 28,  102 => 27,  99 => 26,  93 => 24,  91 => 23,  85 => 19,  79 => 16,  74 => 15,  72 => 14,  68 => 12,  64 => 10,  55 => 8,  51 => 7,  48 => 6,  46 => 5,  39 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "themes/custom/IITB_Theme-main/templates/page.html.twig", "/var/www/html/drupal10-rebuild/themes/custom/IITB_Theme-main/templates/page.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("if" => 5, "for" => 7);
        static $filters = array("escape" => 1, "length" => 5);
        static $functions = array("attach_library" => 1);

        try {
            $this->sandbox->checkSecurity(
                ['if', 'for'],
                ['escape', 'length'],
                ['attach_library']
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
