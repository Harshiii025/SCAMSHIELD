
<?php

class RiskScoringService
{
    public function assess($ruleBasedScore, $intelStatus)
    {
        $ruleBasedScore = max(0, min(100, (int) $ruleBasedScore));

        $threatIntelScore = null;
        $finalScore = $ruleBasedScore;
        $indicators = [];

        if ($intelStatus === 'listed') {

            $threatIntelScore = 100;
            $finalScore = 100;

            $indicators[] =
                'URLhaus reports this URL as associated with malware distribution.';

        } elseif ($intelStatus === 'not_listed') {

            $threatIntelScore = 0;

            $indicators[] =
                'URL was not found in URLhaus. This does not prove it is safe.';

        } else {

            $indicators[] =
                'URLhaus check was unavailable. Only local analysis was used.';
        }

        if ($finalScore >= 60) {
            $riskLevel = 'malicious';
        } elseif ($finalScore >= 20) {
            $riskLevel = 'suspicious';
        } else {
            $riskLevel = 'safe';
        }

        return [
            'score' => $finalScore,
            'risk_level' => $riskLevel,
            'rule_based_score' => $ruleBasedScore,
            'threat_intel_score' => $threatIntelScore,
            'indicators' => $indicators
        ];
    }
}
