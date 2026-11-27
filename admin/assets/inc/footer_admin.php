</main>
    </div>
</div>

<script>
    const dashBody = document.body;
    const dashLampControl = document.getElementById('dashboardLampControl');
    const dashPullCord = document.getElementById('dashboardPullCord');
    const dashLampStatus = document.getElementById('dashboardLampStatus');

    const dashModes = [
        { className: 'lamp-blue', label: 'Biru Muda' },
        { className: 'lamp-green', label: 'Hijau Muda' },
        { className: 'lamp-gold', label: 'Gold' },
        { className: '', label: 'OFF' }
    ];

    let dashIndex = parseInt(localStorage.getItem('adminLampMode') || '0', 10);
    if (isNaN(dashIndex) || dashIndex < 0 || dashIndex >= dashModes.length) {
        dashIndex = 0;
    }

    function applyDashboardLamp(index) {
        dashBody.classList.remove('lamp-blue', 'lamp-green', 'lamp-gold');
        if (dashModes[index].className) {
            dashBody.classList.add(dashModes[index].className);
        }
        if (dashLampStatus) {
            dashLampStatus.textContent = dashModes[index].label;
        }
    }

    applyDashboardLamp(dashIndex);

    if (dashLampControl) {
        dashLampControl.addEventListener('click', () => {
            dashIndex = (dashIndex + 1) % dashModes.length;
            localStorage.setItem('adminLampMode', dashIndex);
            applyDashboardLamp(dashIndex);

            if (dashPullCord) {
                dashPullCord.classList.add('pulled');
                setTimeout(() => {
                    dashPullCord.classList.remove('pulled');
                }, 250);
            }
        });
    }
</script>

</body>
</html>