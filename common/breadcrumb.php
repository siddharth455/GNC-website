<?php
/**
 * common/breadcrumb.php
 * ---------------------------------------------------------------------------
 * Home › School › Course breadcrumb for every course page - the visible trail
 * and the matching BreadcrumbList JSON-LD, printed from one place so the two
 * can never disagree.
 *
 * Call it where the trail should appear (directly after the page hero):
 *
 *     <?php gnc_breadcrumb(); ?>
 *
 * The trail is looked up by the page's canonical path, so a new course page
 * only needs an entry in gnc_breadcrumb_map() below.
 */

if (!function_exists('gnc_breadcrumb')) {

    /** School pages: key => [name, path] */
    function gnc_breadcrumb_schools()
    {
        return [
            'paramedical' => ['School of Paramedical Sciences', '/paramedical-college-in-dehradun-uttarakhand'],
            'pharmacy'    => ['School of Pharmacy', '/pharmacy-college-in-dehradun-uttarakhand'],
            'health'      => ['School of Health Science', '/top-health-science-college-in-dehradun-uttarakhand'],
            'nursing'     => ['School of Nursing', '/nursing-college-in-dehradun-uttarakhand'],
            'life'        => ['School of Life & Allied Sciences', '/top-college-for-life-and-allied-sciences-in-dehradun-uttarakhand'],
            'computer'    => ['School of Computer Science', '/best-college-for-computer-science-in-dehradun'],
            'management'  => ['School of Management', '/best-management-college-in-dehradun'],
            'agriculture' => ['School of Agriculture Sciences', '/best-bsc-agriculture-college-in-dehradun-uttarakhand'],
            'hotel'       => ['School of Hotel Management', '/best-hotel-management-college-in-dehradun'],
        ];
    }

    /** Course pages: canonical path => [school key, course name] */
    function gnc_breadcrumb_map()
    {
        return [
            '/best-bmrit-bachelor-in-medical-radio-imagingtechnology-college-in-dehradun' => ['paramedical', 'BMRIT'],
            '/best-bmlt-college-in-dehradun'                     => ['paramedical', 'BMLT'],
            '/best-bpt-college-in-dehradun-uttarakhand'          => ['paramedical', 'BPT'],
            '/bpt-global'                                        => ['paramedical', 'BPT (Global Track)'],
            '/best-bsc-optometry-college-in-dehradun'            => ['paramedical', 'B.Sc Optometry'],
            '/best-operation-theatre-technology-colleges-in-dehradun' => ['paramedical', 'Operation Theatre Technology'],
            '/masters-in-lab-technician'                         => ['paramedical', 'M.Sc Medical Laboratory Technology'],
            '/best-mpt-master-of-physiotherapy-college'          => ['paramedical', 'Master of Physiotherapy (MPT)'],

            '/best-college-for-b-pharmacy-in-dehradun-uttarakhand'    => ['pharmacy', 'B.Pharm'],
            '/b-pharm-lateral-entry-colleges-in-dehradun-uttarakhand' => ['pharmacy', 'B.Pharm Lateral Entry'],
            '/best-college-for-d-pharm-in-dehradun-uttarakhand'       => ['pharmacy', 'D.Pharm'],

            '/master-of-public-health'           => ['health', 'Master of Public Health (MPH)'],
            '/master-of-hospital-administration' => ['health', 'Master of Hospital Administration (MHA)'],

            '/best-b-sc-nursing-colleges-in-dehradun' => ['nursing', 'B.Sc Nursing'],
            '/nursing-global'                         => ['nursing', 'B.Sc Nursing (Global Track)'],
            '/best-gnm-college-in-dehradun'           => ['nursing', 'GNM'],
            '/gnm-global'                             => ['nursing', 'GNM (Global Track)'],
            '/post-basic-nursing'                     => ['nursing', 'Post Basic B.Sc Nursing'],

            '/bsc-microbiology-colleges-in-dehradun-uttarakhand' => ['life', 'B.Sc Microbiology'],
            '/bsc-biotechnology'                                 => ['life', 'B.Sc Biotechnology'],
            '/bsc-food-technology'                               => ['life', 'B.Sc Food Technology'],
            '/bsc-pcm-colleges-in-dehradun-uttarakhand'          => ['life', 'B.Sc PCM'],
            '/bsc-cbz'                                           => ['life', 'B.Sc CBZ'],
            '/bsc-geology-college-in-dehradun-uttarakhand'       => ['life', 'B.Sc Geology'],
            '/msc-microbiology-colleges-in-dehradun'             => ['life', 'M.Sc Microbiology'],
            '/msc-food-tech-colleges-in-dehradun-uttarakhand'    => ['life', 'M.Sc Food Technology'],
            '/msc-chemistry-colleges-in-dehradun-uttarakhand'    => ['life', 'M.Sc Chemistry'],
            '/msc-physics-college-in-dehradun-uttarakhand'       => ['life', 'M.Sc Physics'],
            '/msc-botany-colleges-in-uttarakhand'                => ['life', 'M.Sc Botany'],
            '/msc-zoology-colleges-in-dehradun-uttarakhand'      => ['life', 'M.Sc Zoology'],

            '/best-college-for-btech-computer-science-in-dehradun-uttarakhand' => ['computer', 'B.Tech CSE'],
            '/best-college-for-bca-in-dehradun-uttarakhand'                    => ['computer', 'BCA'],

            '/best-bba-college-in-dehradun' => ['management', 'BBA'],

            '/agriculture-science'                    => ['agriculture', 'B.Sc Agriculture'],
            '/best-bsc-forestry-colleges-in-dehradun' => ['agriculture', 'B.Sc Forestry'],
            '/best-msc-agronomy-colleges-in-dehradun' => ['agriculture', 'M.Sc Agronomy'],
            '/msc-horticulture'                       => ['agriculture', 'M.Sc Horticulture'],

            '/best-dhm-colleges-in-dehradun' => ['hotel', 'Diploma in Hotel Management (DHM)'],
        ];
    }

    function gnc_breadcrumb()
    {
        // Never let the breadcrumb take the rest of the page down with it.
        try {
            gnc_breadcrumb_render();
        } catch (Throwable $e) {
            error_log("gnc_breadcrumb: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
        }
    }

    function gnc_breadcrumb_render()
    {
        $site = defined('GNC_SITE_URL') ? GNC_SITE_URL : 'https://gnc.edu.in';
        $path = function_exists('gnc_canonical_path') ? gnc_canonical_path() : '/';
        $map  = gnc_breadcrumb_map();
        $key  = strtolower($path);
        if (!isset($map[$key])) {
            return;
        }
        list($schoolKey, $course) = $map[$key];
        $schools = gnc_breadcrumb_schools();
        if (!isset($schools[$schoolKey])) {
            return;
        }
        list($schoolName, $schoolPath) = $schools[$schoolKey];

        $trail = [
            ['Home', $site . '/'],
            [$schoolName, $site . $schoolPath],
            [$course, $site . $key],
        ];

        $items = [];
        foreach ($trail as $i => $crumb) {
            list($name, $url) = $crumb;
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => $name,
                'item'     => $url,
            ];
        }
        $schema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
        $e = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
?>
<style>
  .gnc-breadcrumb { background: #f5f7fa; border-bottom: 1px solid #e6e9ef; font-size: 14px; }
  .gnc-breadcrumb ol { list-style: none; margin: 0; padding: 10px 0; display: flex; flex-wrap: wrap; gap: 4px; }
  .gnc-breadcrumb li { color: #555; }
  .gnc-breadcrumb li + li::before { content: "\203A"; margin: 0 6px 0 2px; color: #999; }
  .gnc-breadcrumb a { color: #0f9af1; text-decoration: none; }
  .gnc-breadcrumb a:hover { text-decoration: underline; }
</style>
<nav class="gnc-breadcrumb" aria-label="Breadcrumb">
  <div class="container">
    <ol>
      <li><a href="./"><?= $e($trail[0][0]) ?></a></li>
      <li><a href="<?= $e(ltrim($schoolPath, '/')) ?>"><?= $e($trail[1][0]) ?></a></li>
      <li aria-current="page"><?= $e($trail[2][0]) ?></li>
    </ol>
  </div>
</nav>
<script type="application/ld+json">
<?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>

</script>
<?php
    }
}
