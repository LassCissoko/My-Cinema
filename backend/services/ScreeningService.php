<?php
require_once __DIR__ . '/../repositories/ScreeningRepository.php';
require_once __DIR__ . '/../repositories/MovieRepository.php';

class ScreeningService {
    private ScreeningRepository $screeningRepository;
    private MovieRepository $movieRepository;

    public function __construct(ScreeningRepository $screeningRepository, MovieRepository $movieRepository) {
        $this->screeningRepository = $screeningRepository;
        $this->movieRepository = $movieRepository;
    }

    /**
     * Vérifie qu'une séance peut être planifiée sans conflit horaire.
     * Retourne un message d'erreur ou null si tout est OK.
     */
    public function checkConflict(int $roomId, string $startTime, int $movieId, int $excludeId = 0): ?string {
        $movie = $this->movieRepository->findById($movieId);
        if (!$movie) {
            return 'Film introuvable.';
        }

        if ($this->screeningRepository->hasConflict($roomId, $startTime, $movie->getDuration(), $excludeId)) {
            return 'Cette salle est déjà occupée sur ce créneau (chevauchement de séance).';
        }

        return null;
    }
}
