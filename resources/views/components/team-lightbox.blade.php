<div class="team-lightbox" id="teamLightboxModal" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-label="Team Member Preview">
    <div class="team-lightbox-backdrop" data-team-lightbox-close></div>
    <div class="team-lightbox-dialog">
        <button type="button" class="team-lightbox-close" data-team-lightbox-close aria-label="Close preview">
            <x-icon name="x" size="18" />
        </button>
        <img id="teamLightboxImg" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Team Member" class="team-lightbox-img">
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var emptyPixel = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
        var modal = document.getElementById('teamLightboxModal');
        var modalImg = document.getElementById('teamLightboxImg');
        if (!modal || !modalImg) return;

        function openLightbox(src, alt) {
            modalImg.src = src;
            modalImg.alt = alt || 'Team Member';
            modal.hidden = false;
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            modal.hidden = true;
            modal.setAttribute('aria-hidden', 'true');
            modalImg.src = emptyPixel;
            document.body.style.overflow = '';
        }

        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('[data-team-lightbox]');
            if (trigger) {
                e.preventDefault();
                openLightbox(
                    trigger.getAttribute('data-team-lightbox'),
                    trigger.getAttribute('data-team-title')
                );
                return;
            }
            if (e.target.closest('[data-team-lightbox-close]')) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.hidden) {
                closeLightbox();
            }
        });
    });
</script>
