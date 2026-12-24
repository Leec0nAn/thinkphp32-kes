# ThinkPHP 3.2.5 独立适配包发布

在待发布的金仓仓库提交上构建。构建需要 Bash、PHP CLI 和 `zip`，只打包金仓适配源码和诊断命令，不修改仓库根目录的 Composer 配置。

```bash
bash packaging/thinkphp32-kingbase/build.sh 1.0.5 /tmp
```

在本仓库创建指向该提交的 `adapter-v1.0.5` Release，上传生成的 `thinkphp32-kingbase-1.0.5.zip`。上传后按仓库 README 在原版 ThinkPHP 3.2.5 项目中验证安装。

发新版时，在 `packages.json` 增加对应版本及下载地址，保留旧版本，再以新版本号构建并发布。
