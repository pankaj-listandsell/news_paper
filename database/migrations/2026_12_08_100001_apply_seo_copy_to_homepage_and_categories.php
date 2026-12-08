<?php

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

/**
 * Puts the SEO copy from the editorial brief on the live site, so nobody has
 * to type it into the admin by hand after deploying. Everything here stays
 * editable afterwards: the homepage under General Settings, each category
 * under Categories.
 *
 * Categories are matched by slug; a slug that does not exist is skipped.
 */
return new class extends Migration
{
    private const SETTINGS = [
        'home_meta_title'  => 'Nachrichten aus Berlin & Brandenburg | Hauptstadt Report',
        'site_description' => 'Aktuelle Nachrichten aus Berlin und Brandenburg zu Politik, Wirtschaft, Sport, Kultur und Stadtleben. Lokale News und Hintergründe.',
        'home_heading'     => 'Nachrichten aus Berlin',
        'site_tagline'     => 'Hauptstadt-Report ist Ihr Nachrichtenportal für aktuelle Informationen aus Berlin. Seit 2026 berichten wir unabhängig, informativ und zeitnah über Politik, Wirtschaft, Sport, Kultur sowie Großveranstaltungen in allen Berliner Bezirken und der gesamten Metropolregion. Bleiben Sie stets auf dem Laufenden über die neuesten Entwicklungen – direkt aus der Hauptstadt.',
    ];

    /** slug => [meta_title, meta_description, heading (H1), description (subheading)] */
    private const CATEGORIES = [
        'politik' => [
            'Aktuelle Politik aus Deutschland – Politische Nachrichten',
            'Die neuesten politischen Nachrichten, aktuelle Entwicklungen und Analysen aus Deutschland. Bleiben Sie auf dem Laufenden über das politische Geschehen, politische Maßnahmen und politische Debatten.',
            'Politische Nachrichten',
            'Aktuelle Nachrichten zur deutschen Politik, wichtige Entscheidungen, Diskussionen und Updates zu Entwicklungen im politischen Bereich.',
        ],
        'sport' => [
            'Sportnachrichten – aktuelle nachrichten sport | Hauptstadt Report',
            'Aktuelle Sportnachrichten: Lesen Sie die neuesten Sportmeldungen, wichtige Ergebnisse, Updates zum Fußball sowie aktuelle Entwicklungen aus der Welt des Sports.',
            'Sportnachrichten',
            'Bleiben Sie auf dem Laufenden, was die Sportwelt betrifft: Fußball-Updates, Ergebnisse und Entwicklungen – hier erfahren Sie, was sich heute in der Welt des Sports tut.',
        ],
        'wirtschaft' => [
            'Wirtschaftsnachrichten – Aktuelles aus Deutschland',
            'Aktuelle Wirtschaftsnachrichten: Informationen zu bedeutenden Unternehmen, den Finanzmärkten, der Gesamtwirtschaft, der Wirtschaftspolitik und weiteren Themen aus Deutschland.',
            'Wirtschaftsnachrichten',
            'Die neuesten Wirtschaftsnachrichten aus Deutschland bieten einen Überblick über Marktentwicklungen, Unternehmen, die Wirtschaftslage sowie zentrale wirtschaftspolitische Themen.',
        ],
        'technik' => [
            'Technik-Neuigkeiten & Technologie-News | Hauptstadt Report',
            'Technik-Neuigkeiten heute: Aktuelle Technologie-News zu Gadgets, Apps, Innovationen, digitalen Trends und neuen Entwicklungen aus der Tech-Branche.',
            'Technik-Neuigkeiten',
            'Aktuelle Technologie-News heute: Neuigkeiten zu Gadgets, Apps, digitalen Innovationen, Technik-Trends und wichtigen Entwicklungen der Technologiebranche.',
        ],
        'unterhaltung' => [
            'Unterhaltung Nachrichten – Aktuelle Schlagzeilen',
            'Aktuelle Nachrichten aus der Unterhaltung: Lesen Sie neue Schlagzeilen zu Prominenten, Kultur, Musik, Film, TV und dem Berliner Stadtleben.',
            'Nachrichten Unterhaltung',
            'Aktuelle Nachrichten aus der Unterhaltungswelt, spannende Schlagzeilen, Neuigkeiten zu Prominenten, Musik, Film, Fernsehen und Kultur.',
        ],
        'welt' => [
            'Welt News – Aktuelle Nachrichten aus aller Welt',
            'Welt News aktuell: Lesen Sie Nachrichten aus aller Welt zu Politik, Konflikten, Wirtschaft, internationalen Ereignissen und wichtigen globalen Entwicklungen.',
            'Welt News',
            'Aktuelle Nachrichten aus aller Welt, internationale Schlagzeilen, wichtige Ereignisse und Hintergründe zu Entwicklungen rund um den Globus.',
        ],
    ];

    public function up(): void
    {
        foreach (self::SETTINGS as $key => $value) {
            Setting::set($key, $value);
        }

        foreach (self::CATEGORIES as $slug => [$metaTitle, $metaDescription, $heading, $description]) {
            Category::where('slug', $slug)->update([
                'meta_title'       => $metaTitle,
                'meta_description' => $metaDescription,
                'heading'          => $heading,
                'description'      => $description,
            ]);
        }
    }

    public function down(): void
    {
        // Content only — the previous copy is not kept, so there is nothing
        // to restore. Edit it in the admin instead.
    }
};
