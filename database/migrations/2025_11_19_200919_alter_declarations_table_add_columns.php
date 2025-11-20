<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('declarations', function (Blueprint $table) {
            // Supprimer les anciennes colonnes obsolètes (si elles existent)
            if (Schema::hasColumn('declarations', 'declaration_date')) {
                $table->dropColumn('declaration_date');
            }
            if (Schema::hasColumn('declarations', 'amount')) {
                $table->dropColumn('amount');
            }

            // Ajouter les nouvelles colonnes SEULEMENT si elles n'existent pas
            if (!Schema::hasColumn('declarations', 'declaration_type')) {
                $table->enum('declaration_type', ['dsf', 'tva', 'is'])->default('dsf')->after('user_id');
            }

            if (!Schema::hasColumn('declarations', 'fiscal_year')) {
                $table->integer('fiscal_year')->after('declaration_type');
            }

            if (!Schema::hasColumn('declarations', 'period')) {
                $table->enum('period', ['Q1', 'Q2', 'Q3', 'Q4', 'M01', 'M02', 'M03', 'M04', 'M05', 'M06', 'M07', 'M08', 'M09', 'M10', 'M11', 'M12'])->default('Q1')->after('fiscal_year');
            }

            if (!Schema::hasColumn('declarations', 'start_date')) {
                $table->date('start_date')->after('period');
            }

            if (!Schema::hasColumn('declarations', 'end_date')) {
                $table->date('end_date')->after('start_date');
            }

            // Modifier statut en enum (toujours possible)
            $table->enum('status', ['draft', 'validated', 'submitted', 'accepted', 'rejected'])->default('draft')->change();

            // Ajouter les autres champs s'ils n'existent pas
            if (!Schema::hasColumn('declarations', 'total_revenue')) {
                $table->decimal('total_revenue', 15, 2)->nullable()->after('status');
            }

            if (!Schema::hasColumn('declarations', 'total_expenses')) {
                $table->decimal('total_expenses', 15, 2)->nullable()->after('total_revenue');
            }

            if (!Schema::hasColumn('declarations', 'tax_amount')) {
                $table->decimal('tax_amount', 15, 2)->nullable()->after('total_expenses');
            }

            if (!Schema::hasColumn('declarations', 'form_data')) {
                $table->json('form_data')->nullable()->after('tax_amount');
            }

            if (!Schema::hasColumn('declarations', 'audit_results')) {
                $table->json('audit_results')->nullable()->after('form_data');
            }

            if (!Schema::hasColumn('declarations', 'notes')) {
                $table->text('notes')->nullable()->after('audit_results');
            }

            if (!Schema::hasColumn('declarations', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable()->after('notes');
            }

            if (!Schema::hasColumn('declarations', 'validated_at')) {
                $table->timestamp('validated_at')->nullable()->after('submitted_at');
            }
        });

        // Ajouter les index (on essaie mais on ignore les erreurs)
        try {
            Schema::table('declarations', function (Blueprint $table) {
                $table->index(['user_id', 'fiscal_year', 'period']);
                $table->index('status');
            });
        } catch (\Exception $e) {
            // Les index existent déjà, on ignore
        }
    }

    public function down(): void
    {
        Schema::table('declarations', function (Blueprint $table) {
            // Revenir à la structure originale si nécessaire
            if (Schema::hasColumn('declarations', 'declaration_type')) {
                $table->dropColumn('declaration_type');
            }
            // ... etc pour toutes les nouvelles colonnes
        });
    }
};
