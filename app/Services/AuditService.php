namespace App\Services;

use App\Models\Facture;
use App\Models\Paiement;

class AuditService
{
    public function run()
    {
        return [
            'doublons' => $this->detectDoublons(),
            'incoherences' => $this->detectIncoherences(),
            'erreurs_calcul' => $this->detectErreursCalcul(),
            'anomalies_fiscales' => $this->detectAnomaliesFiscales(),
        ];
    }

    private function detectDoublons()
    {
        return Facture::select('numero')
            ->groupBy('numero')
            ->havingRaw('COUNT(*) > 1')
            ->get();
    }

    private function detectIncoherences()
    {
        return Facture::whereColumn('montant_total', '<', 'montant_ht')->get();
    }

    private function detectErreursCalcul()
    {
        return Facture::whereRaw('montant_ht + montant_tva != montant_total')->get();
    }

    private function detectAnomaliesFiscales()
    {
        return Facture::where('taux_tva', '>', 19.25)->get();
    }
}
