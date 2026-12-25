<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of PulseCore for BASE3 Framework.
 *
 * PulseCore provides an account-based circuit puzzle for BASE3.
 * It includes missions, progress tracking and verified game results.
 * The interactive display uses existing BASE3 services and assets.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 *
 * https://base3.de
 **********************************************************************/

namespace Base3\PulseCore\Test\Support;

use Base3\CoreFoundation\Session\AbstractSession;

final class TestSession extends AbstractSession {

	private bool $initialized = false;

	public function start(): bool {
		if ($this->initialized || session_status() === PHP_SESSION_ACTIVE) {
			$this->initialized = true;
			return $this->startNativeSession();
		}
		$this->initialized = true;
		session_name('PULSECORE_TEST');
		$this->isStarted = session_start();
		return $this->isStarted;
	}
}
