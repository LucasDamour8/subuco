<div style="display: flex; height: calc(100vh - 150px); background: white; border-radius: 15px; border: 1px solid #edf2f7; overflow: hidden;">
    
    <div style="width: 300px; border-right: 1px solid #edf2f7; display: flex; flex-direction: column;" class="chat-sidebar">
        <div style="padding: 20px; border-bottom: 1px solid #edf2f7;">
            <h4 style="margin:0;">Messages</h4>
        </div>
        <div style="flex: 1; overflow-y: auto;">
            <div style="padding: 15px; display: flex; align-items: center; gap: 12px; cursor: pointer; background: #f0fdf4; border-left: 4px solid var(--subuco-green);">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: #e2e8f0; display:flex; align-items:center; justify-content:center; font-weight:bold;">JD</div>
                <div style="flex:1;">
                    <div style="font-size: 14px; font-weight: 700;">John Doe</div>
                    <div style="font-size: 12px; color: #718096;">Is the blood available?</div>
                </div>
            </div>
        </div>
    </div>

    <div style="flex: 1; display: flex; flex-direction: column;">
        <div style="padding: 15px 25px; border-bottom: 1px solid #edf2f7; display: flex; align-items: center; justify-content: space-between;">
            <h4 style="margin:0;">John Doe</h4>
            <span style="font-size: 12px; color: #22c55e;">● Online</span>
        </div>

        <div style="flex: 1; padding: 25px; overflow-y: auto; background: #f8fafb; display: flex; flex-direction: column; gap: 15px;">
            <div style="align-self: flex-start; background: white; padding: 12px 18px; border-radius: 15px 15px 15px 0; max-width: 70%; box-shadow: 0 2px 5px rgba(0,0,0,0.05); font-size: 14px;">
                Hello! I wanted to check the status of my donation request.
            </div>
            <div style="align-self: flex-end; background: var(--subuco-green); color: white; padding: 12px 18px; border-radius: 15px 15px 0 15px; max-width: 70%; font-size: 14px;">
                Hi John! Your request has been approved. You can visit the center today.
            </div>
        </div>

        <div style="padding: 20px; border-top: 1px solid #edf2f7; display: flex; gap: 10px;">
            <input type="text" placeholder="Type your message..." style="flex:1; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none;">
            <button style="background: var(--subuco-green); color: white; border: none; padding: 0 25px; border-radius: 10px; font-weight: 700; cursor: pointer;">Send</button>
        </div>
    </div>
</div>

<style>
/* Responsive Fix for Chat */
@media (max-width: 768px) {
    .chat-sidebar { display: none; }
}
</style>