<style>
    @keyframes criticalBlink {
        0% { border-color: #dc2626; box-shadow: 0 0 20px rgba(220, 38, 38, 0.7) inset; }
        50% { border-color: #b91c1c; box-shadow: 0 0 35px rgba(220, 38, 38, 1) inset; }
        100% { border-color: #dc2626; box-shadow: 0 0 20px rgba(220, 38, 38, 0.7) inset; }
    }

    body {
        border: 10px solid #dc2626 !important;
        animation: criticalBlink 1.2s infinite ease-in-out;
    }

    /* Overlay container but positioned at the bottom */
    .critical-overlay {
        position: fixed;
        bottom: 20px;    /* distance from bottom */
        left: 0;
        width: 100%;
        pointer-events: none; /* allows clicking through */
        display: flex;
        justify-content: center;
        z-index: 999999; /* always on top */
    }

    .critical-message {
        background-color: #fee2e2;
        border: 2px solid #ef4444;
        color: #b91c1c;
        padding: 18px 28px;
        border-radius: 12px;
        font-size: 1.2rem;
        font-weight: bold;
        text-align: center;
        box-shadow: 0 0 20px rgba(220, 38, 38, 0.6);
    }
</style>

<div class="critical-overlay">
    <div class="critical-message">
        ⚠️CRITICAL EDIT MODE: You are modifying an existing record!⚠️
    </div>
</div>
