<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Alert;
use App\Entity\User;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Address;

class MailerService
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly string $fromEmail = 'noreply@citizenalert.fr',
        private readonly string $fromName  = 'CitizenAlert'
    ) {}

    public function envoyerConfirmationSignalement(Alert $alert, User $user): void
    {
        $email = (new Email())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($user->getEmail(), $user->getDisplayName() ?? ''))
            ->subject('🚨 Votre signalement a été enregistré — CitizenAlert')
            ->html($this->templateConfirmation($alert, $user));

        try {
            $this->mailer->send($email);
        } catch (\Exception $e) {
            // Log l'erreur sans bloquer l'application
            error_log('Erreur envoi email: ' . $e->getMessage());
        }
    }

    public function envoyerMiseAJourStatut(Alert $alert, User $user, string $ancienStatut): void
    {
        $email = (new Email())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to(new Address($user->getEmail(), $user->getDisplayName() ?? ''))
            ->subject('📋 Mise à jour de votre signalement — CitizenAlert')
            ->html($this->templateMiseAJour($alert, $user, $ancienStatut));

        try {
            $this->mailer->send($email);
        } catch (\Exception $e) {
            error_log('Erreur envoi email: ' . $e->getMessage());
        }
    }

    public function envoyerAlertePopulation(string $destinataire, string $titre, string $message, string $zone): void
    {
        $email = (new Email())
            ->from(new Address($this->fromEmail, $this->fromName))
            ->to($destinataire)
            ->subject('🚨 ALERTE POPULATION — ' . $titre)
            ->html($this->templateAlertePopulation($titre, $message, $zone));

        try {
            $this->mailer->send($email);
        } catch (\Exception $e) {
            error_log('Erreur envoi email: ' . $e->getMessage());
        }
    }

    private function templateConfirmation(Alert $alert, User $user): string
    {
        $nom     = $user->getDisplayName() ?? $user->getEmail();
        $titre   = htmlspecialchars($alert->getTitle());
        $cat     = $alert->getCategory()?->getLabel() ?? 'Non catégorisé';
        $date    = $alert->getCreatedAt()->format('d/m/Y à H:i');
        $id      = $alert->getId();

        return <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head><meta charset="UTF-8"><title>CitizenAlert</title></head>
        <body style="font-family: Arial, sans-serif; background: #f8fafc; margin:0; padding: 20px;">
          <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08);">
            
            <!-- Header -->
            <div style="background: linear-gradient(135deg, #4f46e5, #818cf8); padding: 32px 24px; text-align: center;">
              <h1 style="color: white; margin: 0; font-size: 24px;">🚨 CitizenAlert</h1>
              <p style="color: rgba(255,255,255,0.85); margin: 8px 0 0; font-size: 14px;">Plateforme citoyenne de signalement</p>
            </div>

            <!-- Corps -->
            <div style="padding: 32px 24px;">
              <h2 style="color: #1e293b; margin: 0 0 16px;">Bonjour {$nom} 👋</h2>
              <p style="color: #475569; line-height: 1.6;">
                Votre signalement a bien été enregistré et transmis aux services compétents.
              </p>

              <!-- Carte signalement -->
              <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin: 20px 0;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                  <span style="font-size: 24px;">📋</span>
                  <div>
                    <strong style="color: #1e293b; font-size: 16px;">{$titre}</strong>
                    <p style="color: #64748b; font-size: 13px; margin: 4px 0 0;">#{$id} · {$cat} · {$date}</p>
                  </div>
                </div>
                <div style="background: #fef3c7; border-radius: 6px; padding: 8px 12px; display: inline-block;">
                  <span style="color: #92400e; font-size: 13px; font-weight: 600;">⏳ En attente de traitement</span>
                </div>
              </div>

              <p style="color: #475569; line-height: 1.6; font-size: 14px;">
                Vous serez notifié par email à chaque mise à jour de votre signalement.
                Vous pouvez également suivre son évolution directement sur la plateforme.
              </p>

              <div style="text-align: center; margin: 24px 0;">
                <a href="http://localhost:4200/detail/{$id}"
                   style="background: linear-gradient(135deg, #4f46e5, #818cf8); color: white; padding: 12px 28px; border-radius: 999px; text-decoration: none; font-weight: 600; font-size: 15px;">
                  👁️ Suivre mon signalement
                </a>
              </div>
            </div>

            <!-- Footer -->
            <div style="background: #f8fafc; padding: 20px 24px; text-align: center; border-top: 1px solid #e2e8f0;">
              <p style="color: #94a3b8; font-size: 12px; margin: 0;">
                © 2026 CitizenAlert — Projet DWWM Moulins<br>
                <a href="http://localhost:4200/a-propos" style="color: #4f46e5;">À propos</a> ·
                <a href="http://localhost:4200/contact" style="color: #4f46e5;">Contact</a>
              </p>
            </div>
          </div>
        </body>
        </html>
        HTML;
    }

    private function templateMiseAJour(Alert $alert, User $user, string $ancienStatut): string
    {
        $nom    = $user->getDisplayName() ?? $user->getEmail();
        $titre  = htmlspecialchars($alert->getTitle());
        $statut = $alert->getStatus()->value;
        $id     = $alert->getId();

        $statutLabels = [
            'assigned'    => ['label' => 'Assignée',           'color' => '#3b82f6', 'emoji' => '📋'],
            'in_progress' => ['label' => 'En cours',           'color' => '#8b5cf6', 'emoji' => '🔧'],
            'resolved'    => ['label' => 'Résolue',            'color' => '#10b981', 'emoji' => '✅'],
            'rejected'    => ['label' => 'Classée sans suite', 'color' => '#ef4444', 'emoji' => '❌'],
            'escalated'   => ['label' => 'Escaladée',          'color' => '#dc2626', 'emoji' => '🚨'],
        ];

        $info   = $statutLabels[$statut]  ?? ['label' => $statut,      'color' => '#6b7280', 'emoji' => '📌'];

        return <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head><meta charset="UTF-8"><title>CitizenAlert</title></head>
        <body style="font-family: Arial, sans-serif; background: #f8fafc; margin:0; padding: 20px;">
          <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08);">
            <div style="background: linear-gradient(135deg, #4f46e5, #818cf8); padding: 32px 24px; text-align: center;">
              <h1 style="color: white; margin: 0; font-size: 24px;">🚨 CitizenAlert</h1>
            </div>
            <div style="padding: 32px 24px;">
              <h2 style="color: #1e293b; margin: 0 0 16px;">Bonjour {$nom} 👋</h2>
              <p style="color: #475569;">Votre signalement <strong>{$titre}</strong> a été mis à jour.</p>
              <div style="background: #f8fafc; border-radius: 8px; padding: 20px; margin: 20px 0; text-align: center;">
                <span style="font-size: 40px;">{$info['emoji']}</span>
                <h3 style="color: {$info['color']}; margin: 8px 0 0;">{$info['label']}</h3>
              </div>
              <div style="text-align: center; margin: 24px 0;">
                <a href="http://localhost:4200/detail/{$id}"
                   style="background: linear-gradient(135deg, #4f46e5, #818cf8); color: white; padding: 12px 28px; border-radius: 999px; text-decoration: none; font-weight: 600;">
                  👁️ Voir le détail
                </a>
              </div>
            </div>
            <div style="background: #f8fafc; padding: 20px 24px; text-align: center; border-top: 1px solid #e2e8f0;">
              <p style="color: #94a3b8; font-size: 12px; margin: 0;">© 2026 CitizenAlert — Projet DWWM Moulins</p>
            </div>
          </div>
        </body>
        </html>
        HTML;
    }

    private function templateAlertePopulation(string $titre, string $message, string $zone): string
    {
        return <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head><meta charset="UTF-8"><title>CitizenAlert</title></head>
        <body style="font-family: Arial, sans-serif; background: #f8fafc; margin:0; padding: 20px;">
          <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08);">
            <div style="background: linear-gradient(135deg, #dc2626, #ef4444); padding: 32px 24px; text-align: center;">
              <h1 style="color: white; margin: 0; font-size: 24px;">🚨 ALERTE POPULATION</h1>
              <p style="color: rgba(255,255,255,0.85); margin: 8px 0 0;">CitizenAlert — Système d'alerte FR-Alert</p>
            </div>
            <div style="padding: 32px 24px;">
              <div style="background: #fef2f2; border: 2px solid #ef4444; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                <h2 style="color: #dc2626; margin: 0 0 12px;">{$titre}</h2>
                <p style="color: #475569; margin: 0; line-height: 1.6;">{$message}</p>
                <p style="color: #64748b; font-size: 13px; margin: 12px 0 0;">📍 Zone concernée : {$zone}</p>
              </div>
              <div style="background: #fef3c7; border-radius: 8px; padding: 16px; text-align: center;">
                <p style="color: #92400e; font-weight: 600; margin: 0;">
                  En cas de danger immédiat : appelez le <strong>112</strong>
                </p>
              </div>
            </div>
            <div style="background: #f8fafc; padding: 20px; text-align: center; border-top: 1px solid #e2e8f0;">
              <p style="color: #94a3b8; font-size: 12px; margin: 0;">© 2026 CitizenAlert — Projet DWWM Moulins</p>
            </div>
          </div>
        </body>
        </html>
        HTML;
    }
}
