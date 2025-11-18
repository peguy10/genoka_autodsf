 <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fa; }
        .app-container { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: linear-gradient(180deg, #2d3748 0%, #1a202c 100%); color: white; padding: 20px 0; position: fixed; height: 100vh; }
        .sidebar-header { padding: 0 20px 30px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .logo { font-size: 28px; font-weight: bold; }
        .nav-menu { margin-top: 20px; }
        .nav-item { padding: 12px 20px; display: flex; align-items: center; gap: 12px; color: rgba(255,255,255,0.7); text-decoration: none; transition: all 0.3s ease; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); color: white; border-left: 3px solid #667eea; }
        .main-content { flex: 1; margin-left: 260px; }
        .content-area { padding: 40px; max-width: 1000px; }
        .page-title { font-size: 32px; color: #1a202c; margin-bottom: 30px; }
        .tabs-container { background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; }
        .tabs-header { display: flex; border-bottom: 2px solid #f0f0f0; }
        .tab-button { flex: 1; padding: 18px 25px; background: none; border: none; font-size: 15px; font-weight: 600; color: #666; cursor: pointer; transition: all 0.3s ease; border-bottom: 3px solid transparent; }
        .tab-button:hover { background: #f8f9fa; color: #667eea; }
        .tab-button.active { color: #667eea; border-bottom-color: #667eea; background: #f8f9fa; }
        .tab-content { padding: 40px; display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .section-title { font-size: 20px; font-weight: 600; color: #1a202c; margin-bottom: 20px; }
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; margin-bottom: 8px; color: #333; font-weight: 600; font-size: 14px; }
        .form-group input, .form-group select { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.3s ease; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #667eea; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .profile-photo { width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 40px; font-weight: bold; margin-bottom: 15px; }
        .photo-upload { display: flex; align-items: center; gap: 20px; margin-bottom: 30px; }
        .btn { padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s ease; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .btn-secondary { background: white; color: #667eea; border: 2px solid #667eea; }
        .btn-secondary:hover { background: #667eea; color: white; }
        .notification-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .notification-table th { text-align: left; padding: 12px; background: #f8f9fa; font-weight: 600; color: #666; font-size: 13px; border-bottom: 2px solid #e0e0e0; }
        .notification-table td { padding: 15px 12px; border-bottom: 1px solid #f0f0f0; }
        .notification-table input[type="checkbox"] { width: 20px; height: 20px; cursor: pointer; }
        .info-card { background: #f8f9fa; border-left: 4px solid #667eea; padding: 20px; border-radius: 8px; margin-bottom: 25px; }
        .info-card strong { color: #667eea; }
        .danger-zone { background: #fee2e2; border: 2px solid #fecaca; border-radius: 12px; padding: 25px; margin-top: 30px; }
        .danger-title { color: #dc2626; font-size: 18px; font-weight: 600; margin-bottom: 10px; }
        .danger-text { color: #991b1b; margin-bottom: 15px; }
        .btn-danger { background: #dc2626; color: white; }
        .btn-danger:hover { background: #b91c1c; }
        .back-link { position: fixed; bottom: 20px; right: 20px; background: white; color: #667eea; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
