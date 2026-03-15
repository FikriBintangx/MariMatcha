@extends('layouts.shop')
@section('title', 'Shop Settings')

@section('content')
    <div style="margin-bottom: 32px;">
        <h1 style="font-size: 28px; font-weight: 800;">Settings</h1>
        <p style="color: var(--muted); font-size: 14px;">Manage your account preferences and security settings.</p>
    </div>

    <div
        style="background: var(--card); border: 1px solid var(--border); border-radius: 32px; padding: 48px; display: grid; grid-template-columns: 280px 1fr; gap: 64px; box-shadow: var(--shadow-md);">
        <!-- Settings Sidebar -->
        <div
            style="display: flex; flex-direction: column; gap: 8px; height: fit-content; border-right: 1px solid var(--border); padding-right: 32px;">
            <a href="#" class="nav-item active" onclick="switchSettingsTab(this, 'general')"
                style="padding: 12px 20px; border-radius: 14px; text-decoration: none; font-weight: 700; color: var(--primary); background: var(--primary-light); font-size: 15px; transition: var(--transition);">
                <i class="fas fa-cog" style="margin-right:10px;"></i> General Settings
            </a>
            <a href="#" class="nav-item" onclick="switchSettingsTab(this, 'security')"
                style="padding: 12px 20px; border-radius: 14px; text-decoration: none; font-weight: 600; color: var(--muted); font-size: 15px; transition: var(--transition);">
                <i class="fas fa-shield-alt" style="margin-right:10px;"></i> Password & Security
            </a>
            <a href="#" class="nav-item" onclick="switchSettingsTab(this, 'payment')"
                style="padding: 12px 20px; border-radius: 14px; text-decoration: none; font-weight: 600; color: var(--muted); font-size: 15px; transition: var(--transition);">
                <i class="fas fa-credit-card" style="margin-right:10px;"></i> Payment Methods
            </a>
            <a href="#" class="nav-item" onclick="switchSettingsTab(this, 'notif')"
                style="padding: 12px 20px; border-radius: 14px; text-decoration: none; font-weight: 600; color: var(--muted); font-size: 15px; transition: var(--transition);">
                <i class="fas fa-bell" style="margin-right:10px;"></i> Notifications
            </a>
            <a href="#" class="nav-item"
                style="padding: 12px 20px; border-radius: 14px; text-decoration: none; font-weight: 700; color: #ef4444; font-size: 15px; margin-top: 60px; transition: var(--transition);">
                <i class="fas fa-trash-alt" style="margin-right:10px;"></i> Delete Account
            </a>
        </div>

        <!-- Edit Settings -->
        <div id="settings-content">
            <h3 style="font-size: 22px; font-weight: 900; margin-bottom: 40px; color: var(--text);">General Preferences</h3>
            <form id="settings-form" style="display: grid; gap: 32px;" onsubmit="handleSave(event)">
                <!-- 2FA Toggle -->
                <div
                    style="display: flex; align-items: center; justify-content: space-between; background: var(--bg); padding: 24px; border-radius: 20px; border: 1px solid var(--border);">
                    <div>
                        <div style="font-size: 16px; font-weight: 800; color: var(--text);">Two-Factor Authentication</div>
                        <p style="color: var(--muted); font-size: 14px; margin-top: 6px; font-weight: 500;">Adds an extra
                            layer of security to your account.</p>
                    </div>
                    <div class="toggle-container" onclick="toggleSwitch(this)"
                        style="background: #e2e8f0; width: 56px; height: 30px; border-radius: 15px; position: relative; cursor: pointer; transition: var(--transition);">
                        <div style="max-width: 900px; margin: 0 auto; padding: 20px 0;">
                            <div class="card"
                                style="display: grid; grid-template-columns: 280px 1fr; border-radius: 32px; overflow: hidden; border: 1px solid var(--border); box-shadow: var(--shadow-fine);">
                                <!-- Sidebar Settings -->
                                <div
                                    style="background: var(--bg); border-right: 1px solid var(--border); padding: 40px 24px;">
                                    <h2
                                        style="font-size: 14px; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 24px; padding-left: 12px;">
                                        Settings</h2>
                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        <div class="nav-item active" style="cursor: pointer;"
                                            onclick="switchSettingsTab(this, 'general')">
                                            <i class="fas fa-cog"></i> General Settings
                                        </div>
                                        <div class="nav-item" style="cursor: pointer;"
                                            onclick="switchSettingsTab(this, 'security')">
                                            <i class="fas fa-shield-halved"></i> Password & Security
                                        </div>
                                        <div class="nav-item" style="cursor: pointer;"
                                            onclick="switchSettingsTab(this, 'payment')">
                                            <i class="fas fa-credit-card"></i> Payment Methods
                                        </div>
                                        <div class="nav-item" style="cursor: pointer;"
                                            onclick="switchSettingsTab(this, 'notifications')">
                                            <i class="fas fa-bell"></i> Notifications
                                        </div>
                                        <div
                                            style="margin-top: 32px; border-top: 1px solid var(--border); padding-top: 24px;">
                                            <a href="#"
                                                style="color: #ef4444; text-decoration: none; font-size: 14px; font-weight: 700; display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 12px; transition: var(--transition);"
                                                onmouseover="this.style.background='#fef2f2'"
                                                onmouseout="this.style.background='transparent'">
                                                <i class="fas fa-trash-alt"></i> Delete Account
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Content Area -->
                                <div style="padding: 48px; position: relative;">
                                    <div id="settings-content">
                                        <h1 id="tab-title"
                                            style="font-size: 28px; font-weight: 900; color: var(--text); margin-bottom: 32px;">
                                            General Settings</h1>

                                        <div style="display: flex; flex-direction: column; gap: 24px;">
                                            <!-- Display Language -->
                                            <div style="background: white; border: 1.5px solid var(--border); border-radius: 24px; padding: 24px; display: flex; align-items: center; justify-content: space-between; transition: var(--transition); box-shadow: var(--shadow-sm);"
                                                onmouseover="this.style.borderColor='var(--primary)'"
                                                onmouseout="this.style.borderColor='var(--border)'">
                                                <div style="display: flex; gap: 16px; align-items: center;">
                                                    <div
                                                        style="width: 44px; height: 44px; background: var(--bg); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 18px;">
                                                        <i class="fas fa-language"></i>
                                                    </div>
                                                    <div>
                                                        <div style="font-size: 15px; font-weight: 800; color: var(--text);">
                                                            Display Language</div>
                                                        <div style="font-size: 13px; color: var(--muted);">Select your
                                                            preferred language for the interface.</div>
                                                    </div>
                                                </div>
                                                <div style="display: flex; gap: 8px;">
                                                    <a href="{{ route('shop.set-locale', 'id') }}"
                                                        style="padding: 10px 20px; border-radius: 12px; border: 1.5px solid {{ App::getLocale() === 'id' ? 'var(--primary)' : 'var(--border)' }}; background: {{ App::getLocale() === 'id' ? 'var(--primary-light)' : 'white' }}; color: {{ App::getLocale() === 'id' ? 'var(--primary)' : 'var(--text)' }}; font-weight: 700; font-size: 13px; text-decoration: none; transition: var(--transition);">Bahasa
                                                        Indonesia</a>
                                                    <a href="{{ route('shop.set-locale', 'en') }}"
                                                        style="padding: 10px 20px; border-radius: 12px; border: 1.5px solid {{ App::getLocale() === 'en' ? 'var(--primary)' : 'var(--border)' }}; background: {{ App::getLocale() === 'en' ? 'var(--primary-light)' : 'white' }}; color: {{ App::getLocale() === 'en' ? 'var(--primary)' : 'var(--text)' }}; font-weight: 700; font-size: 13px; text-decoration: none; transition: var(--transition);">English</a>
                                                </div>
                                            </div>

                                            <!-- 2FA Toggle -->
                                            <div style="background: white; border: 1.5px solid var(--border); border-radius: 24px; padding: 24px; display: flex; align-items: center; justify-content: space-between; transition: var(--transition); box-shadow: var(--shadow-sm);"
                                                onmouseover="this.style.borderColor='var(--primary)'"
                                                onmouseout="this.style.borderColor='var(--border)'">
                                                <div style="display: flex; gap: 16px; align-items: center;">
                                                    <div
                                                        style="width: 44px; height: 44px; background: var(--bg); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 18px;">
                                                        <i class="fas fa-lock-open"></i>
                                                    </div>
                                                    <div>
                                                        <div style="font-size: 15px; font-weight: 800; color: var(--text);">
                                                            Two-Factor Authentication</div>
                                                        <div style="font-size: 13px; color: var(--muted);">Adds an extra
                                                            layer of security to your account.</div>
                                                    </div>
                                                </div>
                                                <div class="toggle-switch" onclick="toggleSwitch(this)"
                                                    style="width: 52px; height: 28px; background: #e2e8f0; border-radius: 20px; position: relative; cursor: pointer; transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
                                                    <div
                                                        style="width: 22px; height: 22px; background: white; border-radius: 50%; position: absolute; top: 3px; left: 4px; transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Newsletter -->
                                            <div style="background: white; border: 1.5px solid var(--border); border-radius: 24px; padding: 24px; display: flex; align-items: center; justify-content: space-between; transition: var(--transition); box-shadow: var(--shadow-sm);"
                                                onmouseover="this.style.borderColor='var(--primary)'"
                                                onmouseout="this.style.borderColor='var(--border)'">
                                                <div style="display: flex; gap: 16px; align-items: center;">
                                                    <div
                                                        style="width: 44px; height: 44px; background: var(--bg); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 18px;">
                                                        <i class="fas fa-paper-plane"></i>
                                                    </div>
                                                    <div>
                                                        <div style="font-size: 15px; font-weight: 800; color: var(--text);">
                                                            Newsletter Subscriptions</div>
                                                        <div style="font-size: 13px; color: var(--muted);">Get weekly
                                                            updates on new arrivals and deals.</div>
                                                    </div>
                                                </div>
                                                <div class="toggle-switch active" onclick="toggleSwitch(this)"
                                                    style="width: 52px; height: 28px; background: var(--primary); border-radius: 20px; position: relative; cursor: pointer; transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
                                                    <div
                                                        style="width: 22px; height: 22px; background: white; border-radius: 50%; position: absolute; top: 3px; left: 26px; transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div style="margin-top: 48px; display: flex; justify-content: flex-end; gap: 16px;">
                                            <button
                                                style="padding: 14px 28px; border-radius: 16px; border: 1.5px solid var(--border); background: white; color: var(--text); font-weight: 800; font-size: 14px; cursor: pointer; transition: var(--transition);"
                                                onmouseover="this.style.background='var(--bg)'"
                                                onmouseout="this.style.background='white'">Discard Changes</button>
                                            <button class="btn-checkout-premium"
                                                style="padding: 14px 32px; border-radius: 16px; width: auto; font-size: 14px;"
                                                onclick="handleSave(this)">
                                                <i class="fas fa-save" style="margin-right: 8px;"></i> Save Changes
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            function toggleSwitch(el) {
                                el.classList.toggle('active');
                                const dot = el.querySelector('div');
                                if (el.classList.contains('active')) {
                                    el.style.background = 'var(--primary)';
                                    dot.style.left = '26px';
                                } else {
                                    el.style.background = '#e2e8f0';
                                    dot.style.left = '4px';
                                }
                            }

                            function switchSettingsTab(el, tab) {
                                document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
                                el.classList.add('active');

                                function handleSave(e) {
                                    e.preventDefault();
                                    const btn = e.target.querySelector('button');
                                    const originalText = btn.innerHTML;
                                    btn.disabled = true;
                                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

                                    setTimeout(() => {
                                        btn.innerHTML = '<i class="fas fa-check"></i> Settings Saved!';
                                        btn.style.background = 'var(--primary)';
                                        setTimeout(() => {
                                            btn.innerHTML = originalText;
                                            btn.style.background = 'var(--text)';
                                            btn.disabled = false;
                                        }, 2000);
                                    }, 1000);
                                }
                        </script>
@endsection